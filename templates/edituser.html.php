<?php if (empty($user) || $user == false): ?>
  <div style="max-width: 600px; margin: 2rem auto;">
    <div style="background-color: #fff6f6; padding: 1.5rem; border-radius: 0.375rem; border: 1px solid #f5c6cb; color: #b71c1c;">
      <strong>User not found.</strong>
      <p style="margin-top: 0.75rem;"><a href="users.php">Back to users</a></p>
    </div>
  </div>
<?php else: ?>
  <div style="max-width: 600px; margin: 2rem auto;">
    <div style="background-color: white; padding: 2rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
      <h2 style="margin-bottom: 1.5rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">Edit User Permissions</h2>
      
      <div style="margin-bottom: 1.5rem; padding: 1rem; background-color: #f8f9fa; border-radius: 0.375rem;">
        <p><strong>Name:</strong> <?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></p>
      </div>
      
      <form method="post" action="">
        <input type="hidden" name="userid" value="<?= htmlspecialchars($user['userid'], ENT_QUOTES, 'UTF-8') ?>">
        
        <div class="form-group">
          <label for="admin_check">User Role</label>
          <select id="admin_check" name="admin_check" required>
            <option value="0" <?php if ($user['admin_check'] == 0) { echo 'selected'; } ?>>Regular User</option>
            <option value="1" <?php if ($user['admin_check'] == 1) { echo 'selected'; } ?>>Administrator</option>
          </select>
        </div>
        
        <div class="form-actions">
          <input type="submit" value="Update Permissions">
          <a href="users.php" class="btn-cancel">Cancel</a>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>
