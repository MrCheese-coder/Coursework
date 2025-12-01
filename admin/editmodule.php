<?php
include '../login/AdminCheck.php';
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';    
try {
    if (isset($_POST['moduleName'])) {
        updateModule($pdo, $_POST['moduleid'], $_POST['moduleName']);
        header('location: modules.php');
    }
    if (!isset($_POST['moduleName'])) {
        $module = getModule($pdo, $_GET['id']);
        $title = 'Edit module';

        ob_start();
        include '../templates/editmodule.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'error has occured';
    $output = 'Error editing module: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
?>
