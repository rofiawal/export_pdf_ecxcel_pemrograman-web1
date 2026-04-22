<?php
$content = file_get_contents(__DIR__ . '/resources/views/vendor/pagination/tailwind.blade.php');
$content = preg_replace('/dark:[^\s\">]+/', '', $content);
$content = str_replace('text-gray-700 bg-gray-200 border border-gray-300', 'text-white bg-purple-600 border border-purple-600 shadow-md shadow-purple-600/30', $content);
$content = str_replace('active:bg-gray-100', 'active:bg-purple-100 hover:bg-slate-50', $content);
$content = str_replace('bg-white', 'bg-white', $content); // Noop for standard
file_put_contents(__DIR__ . '/resources/views/vendor/pagination/tailwind.blade.php', $content);
echo "Pagination styling fixed successfully.";
