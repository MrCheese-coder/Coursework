<?php
include '../login/AdminCheck.php';
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';
try{
    deleteQuestion($pdo, $_POST['questionid']);
    header('location: questions.php');
}catch(PDOException $e){
    $title = 'An error has occured';
    $output = 'Unable to connect to delete question: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
?>
