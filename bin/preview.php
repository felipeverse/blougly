<?php

/**
 * Preview a built Blougly site under its production mount.
 *
 * Reads base_url from the site's config.json, serves the output directory
 * under that path, prints the URL where the site actually lives, and
 * redirects the preview root to the mount.
 */

/**
 * @param array<int, string> $argv
 * @return array{source: string, output: string, port: string}
 */
function previewArgs(array $argv): array
{
    $options = [
        'source' => './source',
        'output' => './public',
        'port' => '8080',
    ];

    for ($i = 1; $i < count($argv); $i++) {
        $arg = $argv[$i];

        if (!str_starts_with($arg, '--')) {
            previewError("Unexpected argument: {$arg}");
        }

        $name = substr($arg, 2);
        $value = null;

        if (str_contains($name, '=')) {
            [$name, $value] = explode('=', $name, 2);

            if ($value === '') {
                previewError("Option --{$name} requires a value");
            }
        }

        if (!array_key_exists($name, $options)) {
            previewError("Unknown option --{$name}");
        }

        if ($value === null) {
            $next = $argv[$i + 1] ?? null;

            if ($next === null || $next === '' || str_starts_with($next, '--')) {
                previewError("Option --{$name} requires a value");
            }

            $value = $next;
            $i++;
        }

        $options[$name] = $value;
    }

    return $options;
}

function previewError(string $message): never
{
    fwrite(STDERR, "Error: {$message}\n\n");
    fwrite(STDERR, "Usage: php bin/preview.php [--source=<dir>] [--output=<dir>] [--port=<number>]\n\n");
    fwrite(STDERR, "Options:\n");
    fwrite(STDERR, "  --source  Path to the source directory (default: ./source)\n");
    fwrite(STDERR, "  --output  Path to the output directory (default: ./public)\n");
    fwrite(STDERR, "  --port    Port to listen on (default: 8080)\n");

    exit(1);
}

/**
 * The base path the site expects to be served from, without trailing slash.
 */
function previewBase(string $sourceDir): string
{
    $configFile = rtrim($sourceDir, '/') . '/config.json';

    if (!is_file($configFile)) {
        return '';
    }

    $config = json_decode((string) file_get_contents($configFile), true);

    if (!is_array($config) || !is_string($config['base_url'] ?? null)) {
        return '';
    }

    $base = '/' . trim($config['base_url'], '/');

    return $base === '/' ? '' : $base;
}

$options = previewArgs($argv);

if (!is_dir($options['source'])) {
    previewError("Source directory does not exist: {$options['source']}");
}

if (!is_dir($options['output'])) {
    previewError("Output directory does not exist: {$options['output']}. Run a build first.");
}

if (!ctype_digit($options['port'])) {
    previewError("Port must be a number: {$options['port']}");
}

$base = previewBase($options['source']);
$docRoot = (string) realpath($options['output']);

if ($base !== '') {
    $previewRoot = sys_get_temp_dir() . '/blougly-preview';
    $link = $previewRoot . $base;

    if (is_link($link) || is_file($link)) {
        unlink($link);
    } elseif (is_dir($link)) {
        previewError("A stale preview directory exists at {$link}. Remove it and try again.");
    }

    @mkdir(dirname($link), 0777, true);

    if (symlink($docRoot, $link)) {
        @file_put_contents(
            $previewRoot . '/index.html',
            "<!DOCTYPE html><meta http-equiv=\"refresh\" content=\"0;url={$base}/\">"
        );
        $docRoot = $previewRoot;
    } else {
        fwrite(STDERR, "Warning: could not create the preview mount for {$base} (symlink unavailable).\n");
        fwrite(STDERR, "Serving at the root instead; links built for {$base} will not resolve.\n");
    }
}

echo "Preview: http://localhost:{$options['port']}{$base}/" . PHP_EOL;

passthru(
    'php -S 0.0.0.0:' . $options['port']
        . ' -t ' . escapeshellarg($docRoot)
        . ' ' . escapeshellarg(__DIR__ . '/serve.php'),
    $exitCode
);

exit($exitCode);
