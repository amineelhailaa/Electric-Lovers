<?php
$en = json_decode(file_get_contents('lang/en.json'), true);
$fr = json_decode(file_get_contents('lang/fr.json'), true);

preg_match_all("/__\('(.*?)'\)/u", file_get_contents('resources/views/landing/index.blade.php'), $matches);
foreach ($matches[1] as $key) {
    if (!isset($en[$key])) { $en[$key] = $key; }
    if (!isset($fr[$key])) { $fr[$key] = $key; }
}

file_put_contents('lang/en.json', json_encode($en, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
file_put_contents('lang/fr.json', json_encode($fr, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo "updated";
