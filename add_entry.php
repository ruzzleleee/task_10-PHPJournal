<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    if (empty($title) || empty($content)) {
        header("Location: myJournal.php?message=error");
        exit();
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO journal (title, content, entry_date) VALUES (?, ?, NOW())");
        $stmt->execute([$title, $content]);
        
        header("Location: myJournal.php?message=added");
        exit();
    } catch(PDOException $e) {
        header("Location: myJournal.php?message=error");
        exit();
    }
} else {
    header("Location: myJournal.php");
    exit();
}
?>
