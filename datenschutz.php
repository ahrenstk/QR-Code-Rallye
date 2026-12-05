<?php
$file = "config/datenschutz.txt";

if (!file_exists($file) || !is_readable($file)) {
    exit;
}

$content = file_get_contents($file);
if ($content === false) {
    exit;
}

header('Content-Type: text/html; charset=utf-8');
echo $content;
?>
