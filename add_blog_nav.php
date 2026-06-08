<?php
/**
 * Batch-adds Blog nav link to all frontend pages
 */
$dir   = __DIR__;
$files = ['about.php','skills.php','services.php','contact.php','hire.php','project_details.php'];

foreach ($files as $f) {
    $path = $dir . '/' . $f;
    if (!file_exists($path)) { echo "SKIP (not found): $f\n"; continue; }

    $c = file_get_contents($path);
    $changed = false;

    // Desktop nav: insert Blog before Contact (only if not already there)
    if (strpos($c, '/blogs.php') === false) {
        $old = '<a href="<?= BASE_URL ?>/contact.php">Contact</a>';
        $new = '<a href="<?= BASE_URL ?>/blogs.php">Blog</a>' . "\n      " . $old;
        if (strpos($c, $old) !== false) {
            $c = str_replace($old, $new, $c);
            $changed = true;
        }

        // Mobile nav: insert Blog before Contact
        $old_mob = '<a href="<?= BASE_URL ?>/contact.php">✉️ Contact</a>';
        $new_mob = '<a href="<?= BASE_URL ?>/blogs.php">✍️ Blog</a>' . "\n    " . $old_mob;
        if (strpos($c, $old_mob) !== false) {
            $c = str_replace($old_mob, $new_mob, $c);
        }
    }

    if ($changed) {
        file_put_contents($path, $c);
        echo "Updated: $f\n";
    } else {
        echo "Already up-to-date: $f\n";
    }
}

// Create the blog uploads directory
$blog_dir = $dir . '/uploads/blog';
if (!is_dir($blog_dir)) {
    mkdir($blog_dir, 0755, true);
    echo "Created: uploads/blog/\n";
} else {
    echo "Exists: uploads/blog/\n";
}

// Create placeholder .htaccess for blog uploads (security)
$htaccess = $blog_dir . '/.htaccess';
if (!file_exists($htaccess)) {
    file_put_contents($htaccess, "Options -Indexes\n<FilesMatch \"\\.php$\">\n  Deny from all\n</FilesMatch>");
    echo "Created: uploads/blog/.htaccess (security)\n";
}

echo "\nDone!\n";
