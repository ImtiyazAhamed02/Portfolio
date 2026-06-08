<?php
require 'config.php';
$dir = UPLOADS_PATH . '/profile';
if (is_dir($dir)) {
    $files = scandir($dir);
    print_r($files);
} else {
    echo "Directory does not exist: $dir";
}
