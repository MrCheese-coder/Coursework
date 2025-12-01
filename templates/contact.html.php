<h2>Contact Admin</h2>

<?php if (isset($contactSuccess)): ?>
  <div style="background-color: #e8f5e9; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #003366; color: #2d6a4f;">
    <strong>✓ <?= htmlspecialchars($contactSuccess, ENT_QUOTES, 'UTF-8') ?></strong>
  </div>
<?php endif; ?>

<?php if (isset($contactError)): ?>
  <div style="background-color: #ffebee; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #c0392b; color: #c0392b;">
    <strong>✗ <?= htmlspecialchars($contactError, ENT_QUOTES, 'UTF-8') ?></strong>
  </div>
<?php endif; ?>

<div style="background-color: white; padding: 2rem; border-radius: 0.375rem; border: 1px solid #e5e7eb; max-width: 600px; margin: 0 auto;">
  <p style="color: #666; margin-bottom: 1.5rem;">Have a question or need assistance? Send a message to one of our administrators.</p>

  <form action="" method="post">
    <div class="form-group" style="margin-bottom: 1.5rem;">
      <label for="adminId" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Select Admin <span style="color: #8B0000;">*</span></label>
      <select name="adminId" id="adminId" required style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.25rem; font-size: 1rem;">
        <option value="">-- Choose an admin --</option>
        <?php foreach ($admins as $admin): ?>
          <option value="<?= htmlspecialchars($admin['userid'], ENT_QUOTES, 'UTF-8') ?>">
            <?= htmlspecialchars($admin['name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($admin['email'], ENT_QUOTES, 'UTF-8') ?>)
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group" style="margin-bottom: 1.5rem;">
      <label for="subject" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Subject <span style="color: #8B0000;">*</span></label>
      <input type="text" name="subject" id="subject" required placeholder="Brief description of your inquiry" 
        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.25rem; font-size: 1rem;">
    </div>

    <div class="form-group" style="margin-bottom: 1.5rem;">
      <label for="message" style="display: block; margin-bottom: 0.5rem; font-weight: 600; color: #333;">Message <span style="color: #8B0000;">*</span></label>
      <textarea name="message" id="message" rows="8" required placeholder="Write your message here..." 
        style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.25rem; font-size: 1rem; font-family: Arial, sans-serif; resize: vertical;"></textarea>
    </div>

    <div class="form-actions" style="display: flex; gap: 1rem;">
      <button type="submit" name="sendContact" style="background-color: #3498db; color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 0.25rem; cursor: pointer; font-size: 1rem; font-weight: 600; transition: all 0.2s;" 
        onmouseover="this.style.backgroundColor='#2980b9';" 
        onmouseout="this.style.backgroundColor='#3498db';">
        Send Message
      </button>
      <a href="index.php" style="background-color: #95a5a6; color: white; text-decoration: none; padding: 0.75rem 1.5rem; border-radius: 0.25rem; font-size: 1rem; font-weight: 600; transition: all 0.2s; display: inline-block;" 
        onmouseover="this.style.backgroundColor='#7f8c8d';" 
        onmouseout="this.style.backgroundColor='#95a5a6';">
        Cancel
      </a>
    </div>
  </form>
</div>
