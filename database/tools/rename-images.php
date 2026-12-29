<?php

declare(strict_types=1);

/*
 * Copies downloaded product images to their new slug names.
 * Your original files are never changed or deleted.
 *
 *   php database/tools/rename-images.php "C:/path/to/source" "C:/path/to/target"         preview
 *   php database/tools/rename-images.php "C:/path/to/source" "C:/path/to/target" --run   copy
 *
 * The source folder must contain images/ and thumbnails/.
 */

require dirname(__DIR__, 2) . '/apps/api/src/Shared/Support/Slugger.php';

use NordicMarket\Shared\Support\Slugger;

$run = in_array('--run', $argv, true);
$args = array_values(array_filter(array_slice($argv, 1), static fn (string $a): bool => $a !== '--run'));

if (count($args) !== 2) {
    exit("Usage: php rename-images.php <source> <target> [--run]\n");
}

[$source, $target] = array_map(static fn (string $p): string => rtrim(str_replace('\\', '/', $p), '/'), $args);

// Makes "beauty/red-lipstick/1.webp" and "beauty_red-lipstick_1.webp" comparable.
$key = static function (string $path): string {
    $withoutExtension = preg_replace('/\.webp$/i', '', $path) ?? $path;

    return Slugger::slugify(rawurldecode($withoutExtension));
};

/** @var list<array{productId: int, category: string, oldName: string, type: string, number: int|null, newFile: string}> $map */
$map = json_decode((string) file_get_contents(__DIR__ . '/image-map.json'), true, 512, JSON_THROW_ON_ERROR);

// 1. Index every downloaded file by its normalized path.
$files = ['images' => [], 'thumbnails' => []];

foreach (array_keys($files) as $type) {
    $folder = "$source/$type";

    if (!is_dir($folder)) {
        exit("Folder not found: $folder\n");
    }

    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS));

    foreach ($iterator as $file) {
        if (strtolower($file->getExtension()) !== 'webp') {
            continue;
        }

        $path = str_replace('\\', '/', $file->getPathname());
        $files[$type][$key(substr($path, strlen($folder) + 1))][] = $path;
    }
}

// 2. Work out which names each image could have been saved under.
$names = [];
$owners = [];

foreach ($map as $index => $image) {
    $endings = $image['type'] === 'images'
        ? ["/{$image['number']}"]
        : ['/thumbnail', '/thumb', '/1', ''];

    foreach ([$image['category'] . '/' . $image['oldName'], $image['oldName']] as $base) {
        foreach ($endings as $ending) {
            $name = $key($base . $ending);
            $names[$index][$name] = true;
            $owners[$image['type']][$name][$index] = true;
        }
    }
}

// 3. Match. Anything unclear is reported, never guessed.
$copies = [];
$problems = [];
$used = [];

foreach ($map as $index => $image) {
    $type = $image['type'];
    $found = [];
    $unclear = false;

    foreach (array_keys($names[$index]) as $name) {
        $name = (string) $name;

        if (!isset($files[$type][$name])) {
            continue;
        }

        if (count($owners[$type][$name]) > 1) {
            $unclear = true;
            continue;
        }

        array_push($found, ...$files[$type][$name]);
    }

    if (count($found) === 1) {
        $copies[$found[0]] = "$target/$type/{$image['newFile']}";
        $used[$found[0]] = true;
        continue;
    }

    $reason = $found !== [] ? 'several files match' : ($unclear ? 'two products share this file name' : 'not found');
    $problems[] = "[$type] product {$image['productId']}: {$image['category']}/{$image['oldName']} -> {$image['newFile']} ($reason)";
}

// 4. Preview or copy.
$copied = 0;

foreach ($copies as $from => $to) {
    if (!$run) {
        continue;
    }

    if (!is_dir(dirname($to)) && !mkdir(dirname($to), 0755, true)) {
        exit('Could not create ' . dirname($to) . "\n");
    }

    if (file_exists($to)) {
        $problems[] = "Already exists, skipped: $to";
        continue;
    }

    if (copy($from, $to)) {
        $copied++;
    } else {
        $problems[] = "Copy failed: $from";
    }
}

foreach (array_slice($copies, 0, 5, true) as $from => $to) {
    echo substr($from, strlen($source) + 1), '  ->  ', substr($to, strlen($target) + 1), "\n";
}

$unused = array_diff(array_merge(...array_values($files['images']), ...array_values($files['thumbnails'])), array_keys($used));

echo "\nMatched: ", count($copies), ' of ', count($map), $run ? ", copied: $copied" : ' (preview, nothing copied)', "\n";
echo 'Problems: ', count($problems), "\n";
echo $problems === [] ? '' : '  ' . implode("\n  ", array_slice($problems, 0, 40)) . "\n";
echo 'Downloaded files not used: ', count($unused), "\n";
echo $unused === [] ? '' : '  ' . implode("\n  ", array_slice($unused, 0, 10)) . "\n";
