<h2>Edit Question</h2>

<div style="background-color: #f0f8f5; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #003366;">
    <p class="text-muted"><strong>Current Question:</strong> <?= htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8') ?></p>
</div>

<form action="" method="post">
    <input type="hidden" name="questionid" value="<?=$question['questionid'];?>">

    <div class="form-group">
        <label for="questiontext">Question Text <span style="color: #8B0000;">*</span></label>
        <textarea name="questiontext" id="questiontext" rows="4" placeholder="Edit your question here..." required><?= htmlspecialchars($question['questiontext'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="form-group">
        <label for="image">Image Name <span style="color: #8B0000;">*</span></label>
        <textarea name="image" id="image" rows="2" placeholder="e.g., image.jpg" required><?= htmlspecialchars($question['image'], ENT_QUOTES, 'UTF-8') ?></textarea>
    </div>

    <div class="form-group">
        <label for="users">Select User <span style="color: #8B0000;">*</span></label>
        <select name="users" id="users" required>
            <option value="">-- Choose a user --</option>
            <?php foreach ($users as $user):?>
                <option value="<?=htmlspecialchars($user['userid'], ENT_QUOTES, 'UTF-8');?>" <?= $user['userid'] == $question['userid'] ? 'selected' : '' ?>>
                    <?=htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach;?>
        </select>
    </div>

    <div class="form-group">
        <label for="modules">Select Module <span style="color: #8B0000;">*</span></label>
        <select name="modules" id="modules" required>
            <option value="">-- Choose a module --</option>
            <?php foreach ($modules as $module):?>
                <option value="<?=htmlspecialchars($module['id'], ENT_QUOTES, 'UTF-8');?>" <?= $module['id'] == $question['moduleid'] ? 'selected' : '' ?>>
                    <?=htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach;?>
        </select>
    </div>

    <div class="form-actions">
        <input type="submit" name="submit" value="Save Changes">
        <a href="questions.php" class="btn-cancel">Cancel</a>
    </div>
</form>