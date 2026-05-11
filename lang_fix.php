<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$content = file_get_contents(base_path('resources/views/landing/index.blade.php'));
preg_match_all('/__\(\'([^\']+)\'\)/', $content, $matches);

$fr = json_decode(file_get_contents(base_path('lang/fr.json')), true) ?? [];
$en = json_decode(file_get_contents(base_path('lang/en.json')), true) ?? [];

$newCount = 0;
foreach(array_unique($matches[1]) as $m) {
    if(!isset($fr[$m])) { $fr[$m] = $m . ' (FR)'; $newCount++; }
    if(!isset($en[$m])) { $en[$m] = $m . ' (EN)'; }
}

file_put_contents(base_path('lang/fr.json'), json_encode($fr, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));
file_put_contents(base_path('lang/en.json'), json_encode($en, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE));

echo "Added $newCount missing strings.\n";
