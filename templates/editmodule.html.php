<div style="max-width: 600px; margin: 2rem auto;">
  <div style="background-color: white; padding: 2rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
    <h2 style="margin-bottom: 1.5rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">Edit Module</h2>
    
    <form method="post" action="">
      <input type="hidden" name="moduleid" value="<?= htmlspecialchars($module['id'], ENT_QUOTES, 'UTF-8') ?>">
      
      <div class="form-group">
        <label for="moduleName">Module Name <span style="color: #8B0000;">*</span></label>
        <input type="text" id="moduleName" name="moduleName" value="<?= htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8') ?>" required>
      </div>
      
      <div class="form-actions">
        <input type="submit" value="Update Module">
        <a href="modules.php" class="btn-cancel">Cancel</a>
      </div>
    </form>
  </div>
</div>
