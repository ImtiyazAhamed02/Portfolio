<?php
$dir = __DIR__;
$files = glob($dir . '/*.php');

$replace_with = '<?php require_once \'includes/frontend_footer.php\'; ?>';

$pattern = '/<footer class="footer">.*?<\/footer>/s';

$count = 0;
foreach ($files as $file) {
    if (basename($file) === 'config.php' || basename($file) === 'download.php') continue;
    
    $content = file_get_contents($file);
    if (preg_match($pattern, $content)) {
        $new_content = preg_replace($pattern, $replace_with, $content);
        file_put_contents($file, $new_content);
        echo "Updated: " . basename($file) . "\n";
        $count++;
    }
}
echo "Replaced footers in $count files.\n";
