<h2>My Profile</h2>

<?php if (isset($profileSuccess)): ?>
  <div style="background-color: #e8f5e9; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #003366; color: #2d6a4f;">
    <strong>✓ <?= htmlspecialchars($profileSuccess, ENT_QUOTES, 'UTF-8') ?></strong>
  </div>
<?php endif; ?>

<?php if (isset($passwordSuccess)): ?>
  <div style="background-color: #e8f5e9; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #003366; color: #2d6a4f;">
    <strong>✓ <?= htmlspecialchars($passwordSuccess, ENT_QUOTES, 'UTF-8') ?></strong>
  </div>
<?php endif; ?>

<?php if (isset($passwordError)): ?>
  <div style="background-color: #ffebee; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #c0392b; color: #c0392b;">
    <strong>✗ <?= htmlspecialchars($passwordError, ENT_QUOTES, 'UTF-8') ?></strong>
  </div>
<?php endif; ?>

<?php if (isset($deleteError)): ?>
  <div style="background-color: #ffebee; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #c0392b; color: #c0392b;">
    <strong>✗ <?= htmlspecialchars($deleteError, ENT_QUOTES, 'UTF-8') ?></strong>
  </div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
  <!-- Update Profile Section -->
  <div style="background-color: white; padding: 1.5rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
    <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">Update Profile</h3>
    <form action="" method="post">
      <input type="hidden" name="action" value="updateProfile">
      
      <div class="form-group" style="margin-bottom: 1rem;">
        <label for="name">Username</label>
        <input type="text" name="name" id="name" value="<?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?>" required style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 0.25rem;">
      </div>

      <div class="form-group" style="margin-bottom: 1rem;">
        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="<?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>" required style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 0.25rem;">
      </div>

      <button type="submit" style="background-color: #3498db; color: white; border: none; padding: 0.5rem 1rem; border-radius: 0.25rem; cursor: pointer; font-weight: 600;">Update Profile</button>
    </form>
  </div>

  <!-- Update Password Section -->
  <div style="background-color: white; padding: 1.5rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
    <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">Change Password</h3>
    <form action="" method="post">
      <input type="hidden" name="action" value="updatePassword">
      
      <div class="form-group" style="margin-bottom: 1rem;">
        <label for="currentPassword">Current Password</label>
        <input type="password" name="currentPassword" id="currentPassword" required style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 0.25rem;">
      </div>

      <div class="form-group" style="margin-bottom: 1rem;">
        <label for="newPassword">New Password</label>
        <input type="password" name="newPassword" id="newPassword" required style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 0.25rem;">
      </div>

      <div class="form-group" style="margin-bottom: 1rem;">
        <label for="confirmPassword">Confirm New Password</label>
        <input type="password" name="confirmPassword" id="confirmPassword" required style="width: 100%; padding: 0.5rem; border: 1px solid #ddd; border-radius: 0.25rem;">
      </div>

      <button type="submit" style="background-color: #3498db; color: white; border: none; padding: 0.5rem 1rem; border-radius: 0.25rem; cursor: pointer; font-weight: 600;">Update Password</button>
    </form>
  </div>
</div>

<!-- Delete Account Section -->
<div style="background-color: #ffebee; padding: 1.5rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
  <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #c0392b; padding-bottom: 0.5rem; color: #c0392b;">Delete Account</h3>
  <p style="color: #666; margin-bottom: 1rem;">Warning: This action is permanent and cannot be undone. All your data will be deleted.</p>
  <form action="" method="post" onsubmit="return confirm('Are you absolutely sure you want to delete your account? This cannot be undone.');">
    <input type="hidden" name="action" value="deleteAccount">
    
    <div class="form-group" style="margin-bottom: 1rem;">
      <label style="display: flex; align-items: center; gap: 0.5rem;">
        <input type="checkbox" name="confirmDelete" id="confirmDelete" value="1" required>
        <span>Yes, I want to permanently delete my account</span>
      </label>
    </div>

    <button type="submit" style="background-color: #c0392b; color: white; border: none; padding: 0.5rem 1rem; border-radius: 0.25rem; cursor: pointer; font-weight: 600;">Delete My Account</button>
  </form>
</div>
