<?php
// export_zip_async.php
// Script eseguito in background per comprimere tutte le registrazioni di un giorno

if (php_sapi_name() !== 'cli') {
    die("This script can only be run from the command line.");
}

if ($argc < 2) {
    die("Usage: php export_zip_async.php YYYY-MM-DD\n");
}

$date = preg_replace('/[^a-zA-Z0-9_-]/', '', $argv[1]);
$root = dirname(__FILE__) . '/..';

require_once "{$root}/scripts/common.php";
$config = get_config();

if (isset($config['EXTRACTED']) && !empty($config['EXTRACTED'])) {
    $extractedDir = rtrim($config['EXTRACTED'], '/');
}
else {
    $home = get_home() ?: $root;
    $extractedDir = "{$home}/BirdSongs/Extracted";
}
$zipDir = "{$extractedDir}/exportsZip";
$user = get_user();

if (!is_dir($zipDir)) {
    @mkdir($zipDir, 0777, true);
}

/**
 * Funzione helper per scrivere lo stato
 */
function update_status($path, $data, $user) {
    file_put_contents($path, json_encode($data), LOCK_EX);
    @chmod($path, 0644);
}

$audioDir = "{$extractedDir}/By_Date/{$date}";

$batchId = $argv[2] ?? null;

$statusFile = $batchId ? "{$zipDir}/eBird_Export_{$batchId}.status" : "{$zipDir}/export_{$date}.status";
$zipFileName = $batchId ? "eBird_Export_{$batchId}.zip" : "Daily_Export_{$date}.zip";
$batchFile = $batchId ? "{$zipDir}/batch_{$batchId}.json" : null;

$finalZipPath = "{$zipDir}/{$zipFileName}";

if (!is_dir($audioDir) && (!$batchId || !file_exists($batchFile))) {
    update_status($statusFile, ['status' => 'error', 'error' => 'Audio directory not found or batch file missing', 'date' => $date, 'timestamp' => time()], $user);
    exit(1);
}

$zip = new ZipArchive();
if ($zip->open($finalZipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    update_status($statusFile, ['status' => 'error', 'error' => 'Cannot create zip file', 'date' => $date, 'timestamp' => time()], $user);
    exit(1);
}

/**
 * Estrae il nome file/cartella in modo sicuro per UTF-8 (evitando path traversal
 * e il bug di basename() su caratteri non-ASCII iniziali con locale C).
 */
function safe_utf8_segment($value) {
    $value = str_replace(["\0", '\\'], ['', '/'], (string) $value);
    $parts = explode('/', $value);
    $segment = trim(end($parts));
    if ($segment === '' || $segment === '.' || $segment === '..') {
        return '';
    }
    return $segment;
}

/**
 * Sanitizza il nome cartella specie preservando caratteri Unicode (es. accenti come "Luì_piccolo").
 */
function sanitize_species_dir($species) {
    $segment = safe_utf8_segment($species);
    if ($segment === '') {
        return 'Unknown_Species';
    }
    $clean = preg_replace('/[^\p{L}\p{M}\p{N}_ .\-()’]/u', '_', $segment);
    if ($clean === null || $clean === '' || $clean === '.' || $clean === '..') {
        return 'Unknown_Species';
    }
    return $clean;
}

$addedFiles = 0;

if ($batchId && file_exists($batchFile)) {
    $filesToZip = json_decode(file_get_contents($batchFile), true);
    $diskFileIndex = null;
    if (is_array($filesToZip)) {
        foreach ($filesToZip as $item) {
            $filename = safe_utf8_segment($item['filename'] ?? '');
            if ($filename === '') {
                continue;
            }
            $species = $item['species'] ?? 'Unknown_Species';
            $safeSpecies = sanitize_species_dir($species);

            $sourcePath = "{$audioDir}/{$safeSpecies}/{$filename}";
            if (file_exists($sourcePath)) {
                $zip->addFile($sourcePath, "{$safeSpecies}/{$filename}");
                $addedFiles++;
                continue;
            }

            $flatSourcePath = "{$audioDir}/{$filename}";
            if (file_exists($flatSourcePath)) {
                $zip->addFile($flatSourcePath, "{$safeSpecies}/{$filename}");
                $addedFiles++;
                continue;
            }

            // Fallback: cerca il file nelle sottocartelle reali di $audioDir
            if ($diskFileIndex === null && is_dir($audioDir)) {
                $diskFileIndex = [];
                $dirs = scandir($audioDir);
                if (is_array($dirs)) {
                    foreach ($dirs as $dir) {
                        if ($dir === '.' || $dir === '..') {
                            continue;
                        }
                        $dirPath = "{$audioDir}/{$dir}";
                        if (!is_dir($dirPath)) {
                            continue;
                        }
                        $dirFiles = scandir($dirPath);
                        if (!is_array($dirFiles)) {
                            continue;
                        }
                        foreach ($dirFiles as $f) {
                            if ($f === '.' || $f === '..') {
                                continue;
                            }
                            if (!isset($diskFileIndex[$f])) {
                                $diskFileIndex[$f] = $dir;
                            }
                        }
                    }
                }
            }

            if (is_array($diskFileIndex) && isset($diskFileIndex[$filename])) {
                $matchedDir = $diskFileIndex[$filename];
                $matchedPath = "{$audioDir}/{$matchedDir}/{$filename}";
                if (file_exists($matchedPath)) {
                    $zip->addFile($matchedPath, "{$matchedDir}/{$filename}");
                    $addedFiles++;
                }
            }
        }
    }
}
else {
    // Standard full day export logic
    $allowedExts = ['wav', 'flac', 'mp3', 'ogg', 'm4a'];
    if (is_dir($audioDir)) {
        $speciesDirs = scandir($audioDir);
        foreach ($speciesDirs as $species) {
            if ($species === '.' || $species === '..')
                continue;
            $speciesPath = "{$audioDir}/{$species}";
            if (is_dir($speciesPath)) {
                $files = scandir($speciesPath);
                foreach ($files as $file) {
                    if ($file === '.' || $file === '..')
                        continue;
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if (in_array($ext, $allowedExts, true)) {
                        $zip->addFile("{$speciesPath}/{$file}", "{$species}/{$file}");
                        $addedFiles++;
                    }
                }
            }
        }
    }
}

$zip->close();

if ($addedFiles === 0) {
    @unlink($finalZipPath);
    update_status($statusFile, ['status' => 'error', 'error' => 'No audio files found', 'date' => $date, 'timestamp' => time()], $user);
}
else {
    update_status($statusFile, ['status' => 'completed', 'filename' => $zipFileName, 'date' => $date, 'timestamp' => time()], $user);
}

if ($batchFile && file_exists($batchFile)) {
    @unlink($batchFile);
}
