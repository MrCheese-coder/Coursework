<?php
include '../login/AdminCheck.php';
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';
if(isset($_POST['questiontext'])){
    try{
        insertQuestion($pdo, $_POST['questiontext'], $_POST['image'], $_POST['users'], $_POST['modules']);
        header('location: questions.php');
    }catch (PDOException $e){
        $title = 'An error has occurred';
        $output = 'Database error: ' . $e->getMessage();
    }   
}
if(!isset($_POST['questiontext'])){
    $title = 'Add a new question';
    $sql_a = 'SELECT * FROM user';
    $users = $pdo->query($sql_a);
    $sql_c = 'SELECT * FROM module';
    $modules = $pdo->query($sql_c);
    ob_start();
    include '../templates/addquestion.html.php';
    $output = ob_get_clean();
}
include '../templates/admin_layout.html.php';
?>