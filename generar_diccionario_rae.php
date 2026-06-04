<?php

$inputFolder = __DIR__ . '/database/data/rae';
$outputFile = __DIR__ . '/database/data/diccionari.json';

$result = [
    "5" => [],
    "6" => [],
    "7" => [],
];

$files = glob($inputFolder . '/*.txt');

if (!$files) {
    die("No s'han trobat fitxers .txt a database/data/rae\n");
}

foreach ($files as $file) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        $line = trim($line);

        if ($line === '') {
            continue;
        }

        if (str_contains($line, ' ') || str_contains($line, '-')) {
            continue;
        }

        if (str_contains($line, ',') || preg_match('/\d/', $line)) {
            continue;
        }

        $word = mb_strtolower($line, 'UTF-8');

        $word = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $word);

        $word = strtolower($word);

        $word = preg_replace('/[^a-z]/', '', $word);

        $length = strlen($word);

        if (!in_array($length, [5, 6, 7], true)) {
            continue;
        }

        $result[(string) $length][] = $word;
    }
}

foreach ($result as $length => $words) {
    $words = array_values(array_unique($words));
    sort($words);
    $result[$length] = $words;
}

file_put_contents(
    $outputFile,
    json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
);

echo "Diccionari generat correctament!\n";
echo "5 lletres: " . count($result["5"]) . "\n";
echo "6 lletres: " . count($result["6"]) . "\n";
echo "7 lletres: " . count($result["7"]) . "\n";
echo "Total: " . (
    count($result["5"]) +
    count($result["6"]) +
    count($result["7"])
) . "\n";