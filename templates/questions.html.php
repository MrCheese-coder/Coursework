<div class="questions-header">
  <p><strong><?=$totalQuestions?></strong> questions have been submitted to the Greenwich's Question Forum</p>
</div>

<?php if (isset($messageSuccess)): ?>
  <div style="background-color: #e8f5e9; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #003366; color: #2d6a4f;">
    <strong>✓ <?= htmlspecialchars($messageSuccess, ENT_QUOTES, 'UTF-8') ?></strong>
  </div>
<?php endif; ?>

<?php if (isset($messageError)): ?>
  <div style="background-color: #ffebee; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #c0392b; color: #c0392b;">
    <strong>✗ <?= htmlspecialchars($messageError, ENT_QUOTES, 'UTF-8') ?></strong>
  </div>
<?php endif; ?>

<?php 
foreach ($questionsArray as $question): ?>
  <div class="question-card" style="display: flex; flex-direction: column;">
    <div class="question-card-header" style="display: flex; justify-content: space-between; align-items: flex-start;">
      <h3 class="question-title"><?= htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8') ?></h3>
    </div>
    
    <div class="question-metadata">
      <div class="question-user">
        <span class="question-user-label">User</span>
        <a href="mailto:<?= htmlspecialchars($question['email'], ENT_QUOTES, 'UTF-8') ?>" class="question-user-value">
          <?= htmlspecialchars($question['name'], ENT_QUOTES, 'UTF-8') ?>
        </a>
      </div>
      
      <div class="question-module">
        <span class="question-module-label">Module</span>
        <span class="question-module-value"><?= htmlspecialchars($question['moduleName'], ENT_QUOTES, 'UTF-8') ?></span>
      </div>
    </div>
    
    <div class="question-image-container">
      <img src="image/<?= htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8') ?>" alt="Question image">
    </div>

    <!-- Message Form (Hidden by default) -->
    <div class="message-form-container-<?= $question['questionid'] ?>" style="display: none; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #ddd;">
      <?php if (isset($_SESSION['UserLogged']) && $_SESSION['UserLogged'] == true): ?>
        <form action="" method="post" style="display: flex; gap: 0.5rem;">
          <input type="hidden" name="questid" value="<?= $question['questionid'] ?>">
          <textarea name="mestext" placeholder="Write your message..." required style="flex: 1; padding: 0.5rem; border: 1px solid #ddd; border-radius: 0.25rem; font-family: Arial, sans-serif; resize: vertical; min-height: 60px;"></textarea>
          <button type="submit" name="sendMessage" value="1" style="background-color: #3498db; color: white; border: none; padding: 0.5rem 1rem; border-radius: 0.25rem; cursor: pointer; font-weight: 600; white-space: nowrap;">Send</button>
        </form>
      <?php else: ?>
        <p style="color: #666; font-size: 0.9rem;"><a href="login/login.php">Login</a> to send a message.</p>
      <?php endif; ?>
    </div>

    <!-- Messages Display -->
    <div class="messages-container-<?= $question['questionid'] ?>" style="display: none; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #ddd;">
      <h4 style="margin-bottom: 1rem; color: #333;">Messages</h4>
      <?php 
        $messages = getMessagesByQuestion($pdo, $question['questionid']);
        if (count($messages) > 0):
      ?>
        <div style="display: flex; flex-direction: column; gap: 0.75rem;">
          <?php foreach ($messages as $message): 
            $voteCount = getMessageVoteCount($pdo, $message['id']);
            $userHasVoted = false;
            if (isset($_SESSION['UserLogged']) && $_SESSION['UserLogged'] == true) {
              $userHasVoted = userHasVoted($pdo, $message['id'], $_SESSION['UserId']);
            }
            $voteButtonTitle = 'Login to vote';
            if (isset($_SESSION['UserLogged']) && $_SESSION['UserLogged'] == true) {
              if ($userHasVoted) {
                $voteButtonTitle = 'Remove vote';
              } else {
                $voteButtonTitle = 'Upvote';
              }
            }
            $voteColor = '#95a5a6';
            if ($userHasVoted) {
              $voteColor = '#e74c3c';
            }
          ?>
            <div style="background-color: #f8f9fa; padding: 0.75rem; border-radius: 0.25rem; border-left: 3px solid #003366;">
              <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                <strong style="color: #003366;"><?= htmlspecialchars($message['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                <span style="font-size: 0.85rem; color: #999;"><?= htmlspecialchars($message['mesdate'], ENT_QUOTES, 'UTF-8') ?></span>
              </div>
              <p style="margin: 0.5rem 0; color: #555; word-wrap: break-word;"><?= htmlspecialchars($message['mestext'], ENT_QUOTES, 'UTF-8') ?></p>
              <div style="display: flex; gap: 1rem; margin-top: 0.5rem; align-items: center;">
                <form action="" method="post" style="display: flex; align-items: center; gap: 0.5rem; margin: 0;">
                  <input type="hidden" name="messageid" value="<?= $message['id'] ?>">
                  <button type="submit" name="voteMessage" style="background: none; border: none; cursor: pointer; font-size: 1.1rem; padding: 0.25rem 0.5rem; border-radius: 0.25rem; transition: all 0.2s;" 
                    onmouseover="this.style.backgroundColor='#e8f4f8';" 
                    onmouseout="this.style.backgroundColor='transparent';" 
                    title="<?= $voteButtonTitle ?>">
                    <span style="color: <?= $voteColor ?>;"> 👍 <?= $voteCount ?></span>
                  </button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p style="color: #999; font-size: 0.9rem;">No messages yet. Be the first to message!</p>
      <?php endif; ?>
    </div>

    <!-- Action Buttons (Bottom) -->
    <div style="display: flex; gap: 1rem; margin-top: auto; padding-top: 1rem; border-top: 1px solid #ddd; justify-content: center; align-items: center;">
      <?php
        $upvoteTitle = 'Login to vote';
        $upvoteColor = '#95a5a6';
        if (isset($_SESSION['UserLogged']) && $_SESSION['UserLogged'] == true) {
          $upvoteTitle = 'Upvote';
          $userVote = getUserQuestionVote($pdo, $question['questionid'], $_SESSION['UserId']);
          if ($userVote == 1) {
            $upvoteColor = '#e74c3c';
          }
        }
        
        $downvoteTitle = 'Login to vote';
        $downvoteColor = '#95a5a6';
        if (isset($_SESSION['UserLogged']) && $_SESSION['UserLogged'] == true) {
          $downvoteTitle = 'Downvote';
          $userVote = getUserQuestionVote($pdo, $question['questionid'], $_SESSION['UserId']);
          if ($userVote == -1) {
            $downvoteColor = '#e74c3c';
          }
        }
      ?>
      <div style="display: flex; gap: 0.5rem; align-items: center;">
        <form action="" method="post" style="display: flex; margin: 0;">
          <input type="hidden" name="questionid" value="<?= $question['questionid'] ?>">
          <input type="hidden" name="voteType" value="1">
          <button type="submit" name="voteQuestion" style="background: none; border: none; cursor: pointer; font-size: 1.2rem; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;" 
            onmouseover="this.style.backgroundColor='#e8f4f8';" 
            onmouseout="this.style.backgroundColor='transparent';" 
            title="<?= $upvoteTitle ?>">
            <span style="color: <?= $upvoteColor ?>;">👍</span>
          </button>
        </form>
        <span style="font-weight: 600; color: #2ecc71; min-width: 30px; text-align: center;"><?= getQuestionUpvotes($pdo, $question['questionid']) ?></span>
      </div>

      <div style="display: flex; gap: 0.5rem; align-items: center;">
        <form action="" method="post" style="display: flex; margin: 0;">
          <input type="hidden" name="questionid" value="<?= $question['questionid'] ?>">
          <input type="hidden" name="voteType" value="-1">
          <button type="submit" name="voteQuestion" style="background: none; border: none; cursor: pointer; font-size: 1.2rem; padding: 0.5rem; border-radius: 0.25rem; transition: all 0.2s;" 
            onmouseover="this.style.backgroundColor='#ffe8e8';" 
            onmouseout="this.style.backgroundColor='transparent';" 
            title="<?= $downvoteTitle ?>">
            <span style="color: <?= $downvoteColor ?>;">👎</span>
          </button>
        </form>
        <span style="font-weight: 600; color: #e74c3c; min-width: 30px; text-align: center;"><?= getQuestionDownvotes($pdo, $question['questionid']) ?></span>
      </div>

      <button class="message-toggle-btn" onclick="toggleMessageForm(this, <?= $question['questionid'] ?>)" style="background-color: #3498db; color: white; border: none; cursor: pointer; padding: 0.6rem 1.2rem; border-radius: 0.25rem; font-size: 1rem; font-weight: 600; transition: all 0.2s; display: flex; align-items: center; gap: 0.5rem; margin-left: auto;" 
        onmouseover="this.style.backgroundColor='#2980b9';" 
        onmouseout="this.style.backgroundColor='#3498db';">
        💬 Chat
      </button>
    </div>
  </div>
<?php endforeach; ?>

<script>
function toggleMessageForm(btn, questionId) {
  const formContainer = document.querySelector('.message-form-container-' + questionId);
  const messagesContainer = document.querySelector('.messages-container-' + questionId);
  
  if (formContainer.style.display === 'none') {
    formContainer.style.display = 'block';
    messagesContainer.style.display = 'block';
    btn.style.backgroundColor = '#e74c3c';
  } else {
    formContainer.style.display = 'none';
    messagesContainer.style.display = 'none';
    btn.style.backgroundColor = '#3498db';
  }
}
</script>
