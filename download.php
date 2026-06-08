<?php
/**
 * Luxora Portfolio — Dedicated Download Handler
 * Prevents 403 Forbidden errors when trying to download PDF resumes using direct links by serving the file securely via PHP.
 */

require_once 'config.php';
require_once 'includes/db.php';

$type = $_GET['type'] ?? '';

if ($type === 'resume') {
    $pdo = db();
    $prof = $pdo->query('SELECT resume FROM profile LIMIT 1')->fetch();

    if ($prof && !empty($prof['resume'])) {
        $file_path = ROOT_PATH . '/uploads/resume/' . $prof['resume'];

        if (file_exists($file_path)) {
            // Serve the file as a download securely
            header('Content-Description: File Transfer');
            header('Content-Type: application/pdf');
            header('Content-Disposition: attachment; filename="resume.pdf"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file_path));
            
            // Clean output buffer before streaming to avoid corrupted PDFs
            if (ob_get_level()) {
                ob_end_clean();
            }
            
            readfile($file_path);
            exit;
        }
    }
}

// Fallback if file not found or invalid type
http_response_code(404);
echo "File not found or no longer available.";
exit;
