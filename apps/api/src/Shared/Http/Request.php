<?php

declare(strict_types=1);

namespace NordicMarket\Shared\Http;

final readonly class Request
{
    private const int MAX_BODY_BYTES = 1_000_000;

    /**
     * @param array<string, mixed> $query
     * @param array<string, string> $headers names in lower case
     * @param array<string, string> $params values from the route, such as {slug}
     */
    public function __construct(
        public string $method,
        public string $path,
        public array $query = [],
        public array $headers = [],
        private string $body = '',
        private array $params = [],
    ) {
    }

    public static function fromGlobals(): self
    {
        $headers = [];

        foreach ($_SERVER as $key => $value) {
            if (is_string($value) && str_starts_with((string) $key, 'HTTP_')) {
                $headers[strtolower(str_replace('_', '-', substr($key, 5)))] = $value;
            }
        }

        // PHP keeps this one outside the HTTP_ group.
        $headers['content-type'] = (string) ($_SERVER['CONTENT_TYPE'] ?? '');

        $path = parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $path = '/' . trim(is_string($path) ? $path : '', '/');

        // Read one byte more than allowed, so we can see that it is too large.
        $body = (string) file_get_contents('php://input', false, null, 0, self::MAX_BODY_BYTES + 1);

        return new self(
            method: self::resolveMethod((string) $_SERVER['REQUEST_METHOD'], $headers),
            path: $path,
            query: $_GET,
            headers: $headers,
            body: $body,
        );
    }

    public function header(string $name): ?string
    {
        return $this->headers[strtolower($name)] ?? null;
    }

    public function queryString(string $name): ?string
    {
        $value = $this->query[$name] ?? null;

        // ?page[]=1 would give an array, so accept text only.
        return is_string($value) ? $value : null;
    }

    public function queryInt(string $name, int $default, int $min, int $max): int
    {
        if (!array_key_exists($name, $this->query)) {
            return $default;
        }

        $value = filter_var($this->queryString($name), FILTER_VALIDATE_INT, [
            'options' => ['min_range' => $min, 'max_range' => $max],
        ]);

        return $value !== false
            ? $value
            : throw new HttpException(400, 'invalid_parameter', "$name must be a number from $min to $max");
    }

    public function param(string $name): string
    {
        return $this->params[$name] ?? throw new \LogicException("Route parameter {$name} does not exist.");
    }

    /** @param array<string, string> $params */
    public function withParams(array $params): self
    {
        return new self($this->method, $this->path, $this->query, $this->headers, $this->body, $params);
    }

    /** @return array<string, mixed> */
    public function json(): array
    {
        $contentType = strtolower(trim(explode(';', $this->header('content-type') ?? '')[0]));

        if ($contentType !== 'application/json') {
            throw new HttpException(415, 'unsupported_media_type', 'Send the request as application/json');
        }

        if (strlen($this->body) > self::MAX_BODY_BYTES) {
            throw new HttpException(413, 'payload_too_large', 'The request is too large');
        }

        try {
            $data = json_decode($this->body, false, 32, JSON_THROW_ON_ERROR);

            if (!$data instanceof \stdClass) {
                throw new HttpException(400, 'invalid_json', 'The request must be a JSON object');
            }

            return json_decode($this->body, true, 32, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new HttpException(400, 'invalid_json', 'The request contains invalid JSON');
        }
    }

    /** @param array<string, string> $headers */
    private static function resolveMethod(string $method, array $headers): string
    {
        $method = strtoupper($method);
        $override = strtoupper($headers['x-http-method-override'] ?? '');

        // InfinityFree blocks PUT, PATCH and DELETE, so they can be sent as POST.
        if ($method === 'POST' && in_array($override, ['PUT', 'PATCH', 'DELETE'], true)) {
            return $override;
        }

        return $method;
    }
}
