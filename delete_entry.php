<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = intval($_POST['id']);
    
    if ($id <= 0) {
        header("Location: myJournal.php?message=error");
        exit();
    }
    
    try {
        $stmt = $pdo->prepare("DELETE FROM journal WHERE id = ?");
        $stmt->execute([$id]);
        
        header("Location: myJournal.php?message=deleted");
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
