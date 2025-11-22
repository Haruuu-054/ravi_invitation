<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $attending = $_POST['will_attend'] === 'Yes' ? 1 : 0;
    
    if (!empty($name)) {
        $stmt = $pdo->prepare("INSERT INTO rsvps (name, attending) VALUES (?, ?)");
        $stmt->execute([$name, $attending]);
        
        echo json_encode(['success' => true, 'message' => 'Thank you for your RSVP!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Please enter your name']);
    }
}
?>