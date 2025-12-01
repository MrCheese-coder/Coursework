<?php if(isset($addSuccess)): ?>
  <div style="background-color: #e8f5e9; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #003366; color: #2d6a4f;">
    <strong>✓ Module added successfully!</strong>
  </div>
<?php endif; ?>

<?php if(isset($deleteSuccess)): ?>
  <div style="background-color: #e8f5e9; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #003366; color: #2d6a4f;">
    <strong>✓ Module deleted successfully!</strong>
  </div>
<?php endif; ?>

<?php if(isset($addError)): ?>
  <div style="background-color: #ffebee; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #8B0000; color: #b71c1c;">
    <strong>✗ <?= htmlspecialchars($addError, ENT_QUOTES, 'UTF-8') ?></strong>
  </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 2rem;">
  
  <!-- Add Module Section -->
  <div style="background-color: white; padding: 1.5rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
    <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">Add New Module</h3>
    
    <form action="" method="post">
        <div class="form-group">
            <label for="moduleName">Module Name <span style="color: #8B0000;">*</span></label>
            <input type="text" name="moduleName" id="moduleName" placeholder="e.g., Web Development 101" required>
        </div>
        
        <div class="form-actions">
            <input type="submit" value="Add Module">
        </div>
    </form>
  </div>

  <!-- Existing Modules Section -->
  <div style="background-color: white; padding: 1.5rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
    <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">Existing Modules (<?= count($modules) ?>)</h3>
    
    <?php if(count($modules) > 0): ?>
      <ul style="list-style: none; padding: 0; margin: 0;">
        <?php foreach($modules as $module): ?>
          <li style="padding: 0.75rem; margin-bottom: 0.5rem; background-color: #f8f9fa; border-radius: 0.375rem; display: flex; justify-content: space-between; align-items: center;">
            <span style="font-weight: 500; color: #333;">
              <?= htmlspecialchars($module['moduleName'], ENT_QUOTES, 'UTF-8') ?>
            </span>
            <div style="display: flex; gap: 0.5rem;">
              <a href="editmodule.php?id=<?= $module['id'] ?>" style="background-color: #3498db; color: white; border: none; padding: 0.4rem 0.8rem; border-radius: 0.25rem; cursor: pointer; font-size: 0.85rem; font-weight: 600; transition: all 0.3s ease; text-decoration: none; display: inline-block;" onmouseover="this.style.backgroundColor='#2980b9';" onmouseout="this.style.backgroundColor='#3498db';">Edit</a>
              <form action="" method="post" style="margin: 0; display: inline;">
                <input type="hidden" name="deletemoduleid" value="<?= $module['id'] ?>">
                <input type="submit" value="Delete" style="background-color: #e74c3c; color: white; border: none; padding: 0.4rem 0.8rem; border-radius: 0.25rem; cursor: pointer; font-size: 0.85rem; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#c0392b';" onmouseout="this.style.backgroundColor='#e74c3c';">
              </form>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php else: ?>
      <p style="color: #999; text-align: center; padding: 1rem;">No modules yet. Add one to get started!</p>
    <?php endif; ?>
  </div>

</div>

