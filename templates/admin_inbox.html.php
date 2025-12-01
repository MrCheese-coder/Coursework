<div style="background-color: white; padding: 1.5rem; border-radius: 0.375rem; border: 1px solid #e5e7eb;">
  <h3 style="margin-bottom: 1rem; border-bottom: 2px solid #003366; padding-bottom: 0.5rem;">
    Inbox 
    <?php if ($unreadCount > 0): ?>
      <span style="background-color: #e74c3c; color: white; padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.85rem; margin-left: 0.5rem;"><?= $unreadCount ?> unread</span>
    <?php endif; ?>
  </h3>
  
  <?php if (count($messages) > 0): ?>
    <div style="display: flex; flex-direction: column; gap: 1rem;">
      <?php foreach ($messages as $message): ?>
        <div style="background-color: <?= $message['is_read'] ? '#f8f9fa' : '#e8f4f8' ?>; padding: 1rem; border-radius: 0.375rem; border-left: 4px solid <?= $message['is_read'] ? '#95a5a6' : '#003366' ?>;">
          <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 0.5rem;">
            <div style="flex: 1;">
              <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                <strong style="color: #003366; font-size: 1.1rem;"><?= htmlspecialchars($message['subject'], ENT_QUOTES, 'UTF-8') ?></strong>
                <?php if (!$message['is_read']): ?>
                  <span style="background-color: #e74c3c; color: white; padding: 0.15rem 0.4rem; border-radius: 0.2rem; font-size: 0.75rem; font-weight: 600;">NEW</span>
                <?php endif; ?>
              </div>
              <div style="font-size: 0.9rem; color: #666;">
                From: <strong><?= htmlspecialchars($message['sender_name'], ENT_QUOTES, 'UTF-8') ?></strong> 
                &lt;<?= htmlspecialchars($message['sender_email'], ENT_QUOTES, 'UTF-8') ?>&gt;
              </div>
              <div style="font-size: 0.85rem; color: #999; margin-top: 0.25rem;">
                <?= htmlspecialchars($message['sent_date'], ENT_QUOTES, 'UTF-8') ?>
              </div>
            </div>
            <?php if (!$message['is_read']): ?>
              <form action="" method="post" style="margin: 0;">
                <input type="hidden" name="messageId" value="<?= $message['id'] ?>">
                <button type="submit" name="markRead" style="background-color: #3498db; color: white; border: none; padding: 0.4rem 0.8rem; border-radius: 0.25rem; cursor: pointer; font-size: 0.85rem; font-weight: 600; transition: all 0.2s;" 
                  onmouseover="this.style.backgroundColor='#2980b9';" 
                  onmouseout="this.style.backgroundColor='#3498db';">
                  Mark as Read
                </button>
              </form>
            <?php endif; ?>
          </div>
          <div style="background-color: white; padding: 1rem; border-radius: 0.25rem; margin-top: 0.75rem;">
            <p style="margin: 0; color: #333; white-space: pre-wrap; word-wrap: break-word;"><?= htmlspecialchars($message['message'], ENT_QUOTES, 'UTF-8') ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <p style="color: #999; text-align: center; padding: 2rem;">No messages in your inbox.</p>
  <?php endif; ?>
</div>
