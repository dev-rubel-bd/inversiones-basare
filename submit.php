<?php
$submissionFile = __DIR__ . '/data/submissions.json';
$submissions = file_exists($submissionFile) ? json_decode(file_get_contents($submissionFile), true) : [];

$submissions[] = [
    'date' => date('Y-m-d H:i:s'),
    'name' => trim($_POST['name'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'product' => trim($_POST['product'] ?? ''),
    'message' => trim($_POST['message'] ?? '')
];

file_put_contents($submissionFile, json_encode($submissions, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
header('Location: index.php#contact');
