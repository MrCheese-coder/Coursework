<?php
include '../login/AdminCheck.php';
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php'; 
try{
    $sql = 'SELECT * FROM question
    INNER JOIN user ON question.userid = user.userid
    INNER JOIN module ON moduleid = module.id';

    $questions = $pdo->query($sql);
    $title = 'Question list';
    $totalQuestions = totalQuestions($pdo);

    ob_start();
    include '../templates/admin_questions.html.php';
    $output = ob_get_clean();
}catch (PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
?>