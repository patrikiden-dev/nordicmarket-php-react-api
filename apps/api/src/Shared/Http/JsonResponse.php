<?php

declare(strict_types=1);

namespace NordicMarket\Shared\Http;

final readonly class JsonResponse
{
    /**
     * @param array<string, mixed>|null $body
     * @param array<string, string> $headers
     */
    private function __construct(
        public int $status,
        public ?array $body,
        public array $headers = [],
    ) {
    }

    /** @param array<string, mixed> $meta extra information, such as page numbers */
    public static function data(mixed $data, int $status = 200, array $meta = []): self
    {
        return new self($status, $meta === [] ? ['data' => $data] : ['data' => $data, 'meta' => $meta]);
    }

    public static function noContent(): self
    {
        return new self(204, null);
    }

    /** @param array<string, string> $headers */
    public static function error(int $status, string $code, string $message, array $headers = []): self
    {
        return new self($status, ['error' => ['code' => $code, 'message' => $message]], $headers);
    }

    public function send(): void
    {
        // Encode first: if this fails, nothing has been sent yet.
        $json = $this->body === null
            ? ''
            : json_encode($this->body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        http_response_code($this->status);
        header('X-Content-Type-Options: nosniff');

        if ($this->body !== null) {
            header('Content-Type: application/json; charset=utf-8');
        }

        foreach ($this->headers as $name => $value) {
            header("$name: $value");
        }

        echo $json;
    }
}