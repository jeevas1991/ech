<?php
/**
 * LOCAL DEVELOPMENT WORKAROUND — not needed on a normal machine.
 *
 * The DSH sandbox puts an inherited `Everyone: DENY(SYNCHRONIZE)` ACE on the
 * workspace. PHP maps W_OK to FILE_GENERIC_WRITE, which includes SYNCHRONIZE,
 * so is_writable() returns false for every directory even though writes succeed.
 * Laravel's two manifest writers therefore throw
 * "The ... directory must be present and writable."
 *
 * This script replaces those two is_writable() probes with a real write probe.
 * It patches files under vendor/, so rerun it after `composer install|update`.
 *
 * Usage: php tools/patch_vendor_writable.php [--check]
 */

declare(strict_types=1);

$base = dirname(__DIR__);
$files = [
    $base . '/vendor/laravel/framework/src/Illuminate/Foundation/PackageManifest.php',
    $base . '/vendor/laravel/framework/src/Illuminate/Foundation/ProviderRepository.php',
];

$original = <<<'PHP'
        if (! is_writable($dirname = dirname($this->manifestPath))) {
            throw new Exception("The {$dirname} directory must be present and writable.");
        }
PHP;

$patched = <<<'PHP'
        $dirname = dirname($this->manifestPath);
        $probe = $dirname . DIRECTORY_SEPARATOR . '.write-probe';
        if (@file_put_contents($probe, (string) microtime(true)) === false) {
            throw new Exception("The {$dirname} directory must be present and writable.");
        }
PHP;

$checkOnly = in_array('--check', $argv, true);
$exit = 0;

foreach ($files as $file) {
    if (! is_file($file)) {
        fwrite(STDERR, "missing: $file\n");
        $exit = 1;
        continue;
    }

    $code = file_get_contents($file);
    $short = basename($file);

    if (str_contains($code, $patched)) {
        echo "$short: already patched\n";
        continue;
    }

    if (! str_contains($code, $original)) {
        fwrite(STDERR, "$short: expected block not found (framework version changed?)\n");
        $exit = 1;
        continue;
    }

    if ($checkOnly) {
        echo "$short: needs patch\n";
        continue;
    }

    file_put_contents($file, str_replace($original, $patched, $code));
    echo "$short: patched\n";
}

exit($exit);
