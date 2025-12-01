<?php
session_start();

try{
    include 'includes/DatabaseConnection.php';
    include 'includes/DatabaseFunctions.php'; 

    if (isset($_POST['sendMessage'])) {
        if (isset($_SESSION['UserLogged']) && $_SESSION['UserLogged'] == true) {
            $mestext = $_POST['mestext'];
            $questid = $_POST['questid'];
            $userid = $_SESSION['UserId'];
            insertMessage($pdo, $mestext, $userid, $questid);
            $messageSuccess = 'Message sent successfully!';
        } else {
            $messageError = 'You must be logged in to send a message.';
        }
    }

    if (isset($_POST['voteMessage'])) {
        if (isset($_SESSION['UserLogged']) && $_SESSION['UserLogged'] == true) {
            $messageid = $_POST['messageid'];
            $userid = $_SESSION['UserId'];
            
            if (userHasVoted($pdo, $messageid, $userid)) {
                removeVote($pdo, $messageid, $userid);
            } else {
                addVote($pdo, $messageid, $userid);
            }
        }
    }

    if (isset($_POST['voteQuestion'])) {
        if (isset($_SESSION['UserLogged']) && $_SESSION['UserLogged'] == true) {
            $questionid = $_POST['questionid'];
            $userid = $_SESSION['UserId'];
            $voteType = (int)$_POST['voteType'];
            addQuestionVote($pdo, $questionid, $userid, $voteType);
        }
    }

    $sql = 'SELECT * FROM question
    INNER JOIN user ON question.userid = user.userid
    INNER JOIN module ON moduleid = module.id';

    $questions = $pdo->query($sql);
    $questionsArray = $questions->fetchAll();
    
    // Sort questions by votes (highest first)
    for ($i = 0; $i < count($questionsArray); $i++) {
        for ($j = $i + 1; $j < count($questionsArray); $j++) {
            $upvotesI = getQuestionUpvotes($pdo, $questionsArray[$i]['questionid']);
            $downvotesI = getQuestionDownvotes($pdo, $questionsArray[$i]['questionid']);
            $scoreI = $upvotesI - $downvotesI;
            
            $upvotesJ = getQuestionUpvotes($pdo, $questionsArray[$j]['questionid']);
            $downvotesJ = getQuestionDownvotes($pdo, $questionsArray[$j]['questionid']);
            $scoreJ = $upvotesJ - $downvotesJ;
            
            if ($scoreJ > $scoreI) {
                $temp = $questionsArray[$i];
                $questionsArray[$i] = $questionsArray[$j];
                $questionsArray[$j] = $temp;
            }
        }
    }

    $title = 'Question list';
    $totalQuestions = totalQuestions($pdo);

    ob_start();
    include 'templates/questions.html.php';
    $output = ob_get_clean();
}catch (PDOException $e){
    $title = 'An error has occured';
    $output = 'Database error: ' . $e->getMessage();
}
include 'templates/layout.html.php';
?>