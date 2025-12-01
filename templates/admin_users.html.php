<?php if (isset($banSuccess)): ?>
  <div style="background-color: #e8f5e9; padding: 1rem; border-radius: 0.375rem; margin-bottom: 1.5rem; border-left: 4px solid #003366; color: #2d6a4f;">
    <strong>✓ User banned successfully!</strong>
  </div>
<?php endif; ?>

<div style="background-color: white; padding: 1.5rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
  <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">All Users (<?= count($users) ?>)</h3>
  
  <?php if (count($users) > 0): ?>
    <table style="width: 100%; border-collapse: collapse;">
      <thead>
        <tr style="background-color: #f8f9fa; border-bottom: 2px solid #003366;">
          <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #333;">Name</th>
          <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #333;">Email</th>
          <th style="padding: 0.75rem; text-align: left; font-weight: 600; color: #333;">Status</th>
          <th style="padding: 0.75rem; text-align: center; font-weight: 600; color: #333;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $user): ?>
          <tr style="border-bottom: 1px solid #e5e7eb;">
            <td style="padding: 0.75rem; color: #333;"><?= htmlspecialchars($user['name'], ENT_QUOTES, 'UTF-8') ?></td>
            <td style="padding: 0.75rem; color: #666;"><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></td>
            <td style="padding: 0.75rem;">
              <?php if ($user['admin_check']): ?>
                <span style="background-color: #003366; color: white; padding: 0.3rem 0.6rem; border-radius: 0.25rem; font-size: 0.85rem; font-weight: 600;">Admin</span>
              <?php else: ?>
                <span style="background-color: #95a5a6; color: white; padding: 0.3rem 0.6rem; border-radius: 0.25rem; font-size: 0.85rem; font-weight: 600;">User</span>
              <?php endif; ?>
            </td>
            <td style="padding: 0.75rem; text-align: center;">
              <div style="display: flex; gap: 0.5rem; justify-content: center;">
                <?php if (!$user['admin_check']): ?>
                  <a href="edituser.php?userid=<?= $user['userid'] ?>" style="background-color: #3498db; color: white; border: none; padding: 0.4rem 0.8rem; border-radius: 0.25rem; cursor: pointer; font-size: 0.85rem; font-weight: 600; transition: all 0.3s ease; text-decoration: none; display: inline-block;" onmouseover="this.style.backgroundColor='#2980b9';" onmouseout="this.style.backgroundColor='#3498db';">Edit</a>
                <?php else: ?>
                  <button style="background-color: #95a5a6; color: white; border: none; padding: 0.4rem 0.8rem; border-radius: 0.25rem; cursor: not-allowed; font-size: 0.85rem; font-weight: 600; opacity: 0.6;" disabled title="Cannot edit other admins">Edit</button>
                <?php endif; ?>
                
                <?php if (!$user['admin_check']): ?>
                  <form action="" method="post" style="margin: 0; display: inline;" onsubmit="return confirm('Are you sure you want to ban this user?');">
                    <input type="hidden" name="banuserid" value="<?= $user['userid'] ?>">
                    <input type="submit" value="Ban" style="background-color: #e74c3c; color: white; border: none; padding: 0.4rem 0.8rem; border-radius: 0.25rem; cursor: pointer; font-size: 0.85rem; font-weight: 600; transition: all 0.3s ease;" onmouseover="this.style.backgroundColor='#c0392b';" onmouseout="this.style.backgroundColor='#e74c3c';">
                  </form>
                <?php else: ?>
                  <button style="background-color: #95a5a6; color: white; border: none; padding: 0.4rem 0.8rem; border-radius: 0.25rem; cursor: not-allowed; font-size: 0.85rem; font-weight: 600; opacity: 0.6;" disabled title="Cannot ban other admins">Ban</button>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p style="color: #999; text-align: center; padding: 1rem;">No users found.</p>
  <?php endif; ?>
</div>
