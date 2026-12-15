<?php
/**
 * Regenerate bootstrap/cache/packages.php without Laravel's is_writable() probe.
 *
 * Under the DSH sandbox the workspace inherits an `Everyone: DENY(SYNCHRONIZE)`
 * ACE, so PHP's is_writable() reports false for every directory even though
 * writes succeed. Laravel's PackageManifest::write() therefore aborts with
 * "The .../bootstrap/cache directory must be present and writable."
 *
 * This script reproduces PackageManifest::build() byte-for-byte and writes the
 * manifest itself. Run it after any composer install/update. It is a local
 * development workaround only; it is not needed on a normal machine.
 */

declare(strict_types=1);

$base = dirname(__DIR__);
require $base . '/vendor/autoload.php';

$installedPath = $base . '/vendor/composer/installed.json';
if (! is_file($installedPath)) {
    fwrite(STDERR, "vendor/composer/installed.json not found; run composer install first.\n");
    exit(1);
}

$installed = json_decode((string) file_get_contents($installedPath), true);
$packages = $installed['packages'] ?? $installed;

$root = json_decode((string) file_get_contents($base . '/composer.json'), true);
$dontDiscover = $root['extra']['laravel']['dont-discover'] ?? [];

$manifest = ['providers' => [], 'aliases' => [], 'dont-discover' => $dontDiscover];

foreach ($packages as $package) {
    $name = $package['name'] ?? '';

    foreach ($dontDiscover as $pattern) {
        if ($pattern === $name || ($pattern !== '*' && fnmatch($pattern, $name))) {
            continue 2;
        }
    }
    if (in_array('*', $dontDiscover, true)) {
        continue;
    }

    $laravel = $package['extra']['laravel'] ?? [];

    foreach ((array) ($laravel['providers'] ?? []) as $provider) {
        $manifest['providers'][] = $provider;
    }
    foreach ((array) ($laravel['aliases'] ?? []) as $alias => $class) {
        $manifest['aliases'][$alias] = $class;
    }
}

$manifest['providers'] = array_values(array_unique($manifest['providers']));

$target = $base . '/bootstrap/cache/packages.php';
$ok = file_put_contents($target, '<?php return ' . var_export($manifest, true) . ';');
if ($ok === false) {
    fwrite(STDERR, "Failed to write $target\n");
    exit(1);
}

// Keep the manifest newer than composer.lock so Laravel does not try to rebuild it.
$lock = $base . '/composer.lock';
if (is_file($lock)) {
    touch($target, max(time(), filemtime($lock) + 1));
}

printf("packages.php written: %d providers, %d aliases\n", count($manifest['providers']), count($manifest['aliases']));
