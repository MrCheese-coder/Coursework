<h2>Add a New Question</h2>

<form action="" method="post">
    <div class="form-group">
        <label for="questiontext">Question Text <span style="color: #8B0000;">*</span></label>
        <textarea name="questiontext" id="questiontext" rows="4" placeholder="Enter your question here..." required></textarea>
    </div>

    <div class="form-group">
        <label for="image">Image Name <span style="color: #8B0000;">*</span></label>
        <textarea name="image" id="image" rows="2" placeholder="e.g., image.jpg" required></textarea>
    </div>

    <div class="form-group">
        <label for="users">Select User <span style="color: #8B0000;">*</span></label>
        <select name="users" id="users" required>
            <option value="">-- Choose a user --</option>
            <?php foreach ($users as $user):?>
                <option value="<?=htmlspecialchars($user['userid'], ENT_QUOTES, 'UTF-8');?>">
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
                <option value="<?=htmlspecialchars($module['id'], ENT_QUOTES, 'UTF-8');?>">
                    <?=htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8'); ?>
                </option>
            <?php endforeach;?>
        </select>
    </div>

    <div class="form-actions">
        <input type="submit" name="submit" value="Add Question">
        <a href="questions.php" class="btn-cancel">Cancel</a>
    </div>
</form>