<?php
require 'config.php';
require 'includes/db.php';
$pdo = db();
$r = $pdo->query("EXPLAIN profile")->fetchAll(PDO::FETCH_ASSOC);
print_r($r);
