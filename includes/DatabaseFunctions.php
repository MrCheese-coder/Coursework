<?php
##REUSABLE QUERY FUNCTION##

function query($pdo, $sql, $parameters = []) {
    $query = $pdo->prepare($sql);
    $query->execute($parameters);
    return $query;
}

##QUESTION FUNCTIONS##

function getQuestion($pdo, $id) {
    $parameters = [':id' => $id];
    $query = query($pdo, 'SELECT * FROM question WHERE questionid = :id', $parameters);
    return $query->fetch();
}

function totalQuestions($pdo) {
	$query = query($pdo, 'SELECT COUNT(*) FROM question');
	$row = $query->fetch();
	return $row[0];
}

function allQuestions($pdo) {
	$questions = query($pdo, 'SELECT question.id, questiontext, name, email, moduleName FROM question
	INNER JOIN user ON userid  = user.id
	INNER JOIN module ON moduleid = module.id');
	return $questions->fetchAll();
}

function insertQuestion($pdo, $questiontext, $image, $userid, $moduleid) {
	$query = 'INSERT INTO question (questiontext, questiondate, image, userid, moduleid)
	VALUES (:questiontext, CURDATE(), :image, :userid, :moduleid)';
	$parameters = [':questiontext' => $questiontext, ':image' => $image, ':userid' => $userid, ':moduleid' => $moduleid];
	query($pdo, $query, $parameters);
}

function updateQuestion($pdo, $questionid, $questiontext, $image, $userid, $moduleid) {
    $query = 'UPDATE question SET questiontext = :questiontext, image = :image, userid = :userid, moduleid = :moduleid WHERE questionid = :id'; 
    $parameters = [':id' => $questionid, ':questiontext' => $questiontext, ':image' => $image, ':userid' => $userid, ':moduleid' => $moduleid];
    query($pdo, $query, $parameters);
}

function deleteQuestion($pdo, $questionid) {
	$parameters = [':id' => $questionid];
	query($pdo, 'DELETE FROM question WHERE questionid = :id', $parameters);
}

##USER FUNCTIONS##

function allUsers($pdo) {
	$users = query($pdo, 'SELECT * FROM user');
	return $users->fetchAll();
}

function allAdmins($pdo) {
	$admins = query($pdo, 'SELECT * FROM user WHERE admin_check = 1');
	return $admins->fetchAll();
}

##MODULE FUNCTIONS##

function allModules($pdo) {
	$modules = query($pdo, 'SELECT * FROM module');
	return $modules->fetchAll();
}

function insertModule($pdo, $moduleName) {
	$query = 'INSERT INTO module (moduleName) VALUES (:moduleName)';
	$parameters = [':moduleName' => $moduleName];
	query($pdo, $query, $parameters);
}

function deleteModule($pdo, $moduleid) {
	$parameters = [':id' => $moduleid];
	query($pdo, 'DELETE FROM module WHERE id = :id', $parameters);
}

function updateModule($pdo, $moduleid, $moduleName) {
	$query = 'UPDATE module SET moduleName = :moduleName WHERE id = :id';
	$parameters = [':id' => $moduleid, ':moduleName' => $moduleName];
	query($pdo, $query, $parameters);
}

function getModule($pdo, $moduleid) {
	$parameters = [':id' => $moduleid];
	$query = query($pdo, 'SELECT * FROM module WHERE id = :id', $parameters);
	return $query->fetch();
}

##USER MANAGEMENT FUNCTIONS##

function getUser($pdo, $userid) {
	$parameters = [':id' => $userid];
	$query = query($pdo, 'SELECT * FROM user WHERE userid = :id', $parameters);
	return $query->fetch();
}

function updateUserAdminCheck($pdo, $userid, $adminCheck) {
	$query = 'UPDATE user SET admin_check = :admin_check WHERE userid = :id';
	$parameters = [':id' => $userid, ':admin_check' => $adminCheck];
	query($pdo, $query, $parameters);
}

function deleteUser($pdo, $userid) {
	$parameters = [':id' => $userid];
	query($pdo, 'DELETE FROM user WHERE userid = :id', $parameters);
}

function updateUserProfile($pdo, $userid, $name, $email) {
	$query = 'UPDATE user SET name = :name, email = :email WHERE userid = :id';
	$parameters = [':id' => $userid, ':name' => $name, ':email' => $email];
	query($pdo, $query, $parameters);
}

function updateUserPassword($pdo, $userid, $password) {
	$query = 'UPDATE user SET password = :password WHERE userid = :id';
	$parameters = [':id' => $userid, ':password' => $password];
	query($pdo, $query, $parameters);
}

##MESSAGE FUNCTIONS##

function insertMessage($pdo, $mestext, $userid, $questid) {
	$query = 'INSERT INTO message (mestext, mesdate, userid, questid) VALUES (:mestext, NOW(), :userid, :questid)';
	$parameters = [':mestext' => $mestext, ':userid' => $userid, ':questid' => $questid];
	query($pdo, $query, $parameters);
}

function getMessagesByQuestion($pdo, $questid) {
	$query = 'SELECT message.*, user.name, user.email FROM message INNER JOIN user ON message.userid = user.userid WHERE message.questid = :questid ORDER BY message.mesdate DESC';
	$parameters = [':questid' => $questid];
	$result = query($pdo, $query, $parameters);
	return $result->fetchAll();
}

##VOTING FUNCTIONS##

function getMessageVoteCount($pdo, $messageid) {
	$query = 'SELECT COUNT(*) as upvotes FROM message_vote WHERE message_id = :messageid AND vote_type = 1';
	$parameters = [':messageid' => $messageid];
	$result = query($pdo, $query, $parameters);
	$row = $result->fetch();
	if ($row) {
		return $row['upvotes'];
	}
	return 0;
}

function userHasVoted($pdo, $messageid, $userid) {
	$query = 'SELECT * FROM message_vote WHERE message_id = :messageid AND user_id = :userid AND vote_type = 1';
	$parameters = [':messageid' => $messageid, ':userid' => $userid];
	$result = query($pdo, $query, $parameters);
	return $result->fetch() ? true : false;
}

function addVote($pdo, $messageid, $userid) {
	$query = 'INSERT INTO message_vote (message_id, user_id, vote_type) VALUES (:messageid, :userid, 1)';
	$parameters = [':messageid' => $messageid, ':userid' => $userid];
	query($pdo, $query, $parameters);
}

function removeVote($pdo, $messageid, $userid) {
	$query = 'DELETE FROM message_vote WHERE message_id = :messageid AND user_id = :userid AND vote_type = 1';
	$parameters = [':messageid' => $messageid, ':userid' => $userid];
	query($pdo, $query, $parameters);
}

##QUESTION VOTING FUNCTIONS##

function getQuestionUpvotes($pdo, $questionid) {
	$query = 'SELECT COUNT(*) as votes FROM question_vote WHERE question_id = :questionid AND vote_type = 1';
	$parameters = [':questionid' => $questionid];
	$result = query($pdo, $query, $parameters);
	$row = $result->fetch();
	if ($row) {
		return $row['votes'];
	}
	return 0;
}

function getQuestionDownvotes($pdo, $questionid) {
	$query = 'SELECT COUNT(*) as votes FROM question_vote WHERE question_id = :questionid AND vote_type = -1';
	$parameters = [':questionid' => $questionid];
	$result = query($pdo, $query, $parameters);
	$row = $result->fetch();
	if ($row) {
		return $row['votes'];
	}
	return 0;
}

function getUserQuestionVote($pdo, $questionid, $userid) {
	$query = 'SELECT vote_type FROM question_vote WHERE question_id = :questionid AND user_id = :userid';
	$parameters = [':questionid' => $questionid, ':userid' => $userid];
	$result = query($pdo, $query, $parameters);
	$row = $result->fetch();
	return $row ? $row['vote_type'] : 0;
}

function addQuestionVote($pdo, $questionid, $userid, $voteType) {
	$existing = getUserQuestionVote($pdo, $questionid, $userid);
	if ($existing != 0) {
		if ($existing == $voteType) {
			removeQuestionVote($pdo, $questionid, $userid);
		} else {
			$query = 'UPDATE question_vote SET vote_type = :voteType WHERE question_id = :questionid AND user_id = :userid';
			$parameters = [':questionid' => $questionid, ':userid' => $userid, ':voteType' => $voteType];
			query($pdo, $query, $parameters);
		}
	} else {
		$query = 'INSERT INTO question_vote (question_id, user_id, vote_type) VALUES (:questionid, :userid, :voteType)';
		$parameters = [':questionid' => $questionid, ':userid' => $userid, ':voteType' => $voteType];
		query($pdo, $query, $parameters);
	}
}

function removeQuestionVote($pdo, $questionid, $userid) {
	$query = 'DELETE FROM question_vote WHERE question_id = :questionid AND user_id = :userid';
	$parameters = [':questionid' => $questionid, ':userid' => $userid];
	query($pdo, $query, $parameters);
}

##CONTACT MESSAGE FUNCTIONS##

function insertContactMessage($pdo, $senderId, $adminId, $subject, $message) {
	$query = 'INSERT INTO contact_messages (sender_id, admin_id, subject, message, sent_date, is_read) VALUES (:sender_id, :admin_id, :subject, :message, NOW(), 0)';
	$parameters = [':sender_id' => $senderId, ':admin_id' => $adminId, ':subject' => $subject, ':message' => $message];
	query($pdo, $query, $parameters);
}

function getAdminMessages($pdo, $adminId) {
	$query = 'SELECT contact_messages.*, user.name as sender_name, user.email as sender_email FROM contact_messages INNER JOIN user ON contact_messages.sender_id = user.userid WHERE contact_messages.admin_id = :admin_id ORDER BY contact_messages.sent_date DESC';
	$parameters = [':admin_id' => $adminId];
	$result = query($pdo, $query, $parameters);
	return $result->fetchAll();
}

function getUnreadMessageCount($pdo, $adminId) {
	$query = 'SELECT COUNT(*) as unread FROM contact_messages WHERE admin_id = :admin_id AND is_read = 0';
	$parameters = [':admin_id' => $adminId];
	$result = query($pdo, $query, $parameters);
	$row = $result->fetch();
	if ($row) {
		return $row['unread'];
	}
	return 0;
}

function markMessageAsRead($pdo, $messageId) {
	$query = 'UPDATE contact_messages SET is_read = 1 WHERE id = :id';
	$parameters = [':id' => $messageId];
	query($pdo, $query, $parameters);
}
