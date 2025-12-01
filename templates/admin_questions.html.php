<div class="questions-header">
  <p><strong><?=$totalQuestions?></strong> questions in the system</p>
</div>

<?php 
foreach ($questions as $question): ?>
  <div class="question-card">
    <div class="question-card-header">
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
      <img src="../image/<?= htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8')?>" alt="Question image">
    </div>
    
    <div class="question-actions">
      <a href="editquestion.php?id=<?=$question['questionid']?>" class="btn-edit">Edit</a>
      
      <form action="deletequestion.php" method="post" style="margin: 0;">
        <input type="hidden" name="questionid" value="<?= $question['questionid'] ?>">
        <input type="submit" value="Delete" class="btn-delete">
      </form>
    </div>
  </div>
<?php endforeach; ?>
