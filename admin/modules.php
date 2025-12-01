<?php
include '../login/AdminCheck.php';
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';
try{
    // Handle delete module request
    if(isset($_POST['deletemoduleid'])){
        deleteModule($pdo, $_POST['deletemoduleid']);
        $deleteSuccess = true;
    }

    // Handle add module request
    if(isset($_POST['moduleName'])){
        if(!empty($_POST['moduleName'])){
            try {
                insertModule($pdo, $_POST['moduleName']);
                $addSuccess = true;
            } catch (PDOException $e) {
                $addError = 'Error adding module: ' . $e->getMessage();
            }
        }
    }

    $modules = allModules($pdo);
    $title = 'Manage Modules';

    ob_start();
    include '../templates/admin_modules.html.php';
    $output = ob_get_clean();

}catch (PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error: ' . $e->getMessage();
}
include '../templates/admin_layout.html.php';
?>
