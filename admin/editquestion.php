<?php
include '../login/AdminCheck.php';
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';
try {
    if (isset($_POST['questiontext'])) {
        updateQuestion($pdo, $_POST['questionid'], $_POST['questiontext'], $_POST['image'], $_POST['users'], $_POST['modules']);
        header('location: questions.php');
    }
    if (!isset($_POST['questiontext'])) {
        $question = getQuestion($pdo, $_GET['id']);
        $title = 'Edit question';

        $sql_a = 'SELECT * FROM user';
        $users = $pdo->query($sql_a);
        $sql_c = 'SELECT * FROM module';
        $modules = $pdo->query($sql_c);

        ob_start();
        include '../templates/editquestion.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e){
    $title = 'error has occured';
    $output = 'Error editing question: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
