<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    
    if (empty($title) || empty($content) || $id <= 0) {
        header("Location: myJournal.php?message=error");
        exit();
    }
    
    try {
        $stmt = $pdo->prepare("UPDATE journal SET title = ?, content = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$title, $content, $id]);
        
        header("Location: myJournal.php?message=updated");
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
