<h2>استعارة جديدة</h2>
<form method="POST" action="/loans/store">
  <select name="user_id" required>
    <option value="">اختر المستخدم</option>
    <?php foreach($users as $u): ?>
      <option value="<?= (int)$u['id'] ?>"><?= htmlspecialchars($u['name']) ?> - <?= htmlspecialchars($u['email']) ?></option>
    <?php endforeach; ?>
  </select>
  <select name="book_id" required>
    <option value="">اختر الكتاب</option>
    <?php foreach($books as $b): ?>
      <option value="<?= (int)$b['id'] ?>"><?= htmlspecialchars($b['title']) ?> - (<?= htmlspecialchars($b['copies']) ?>)</option>
    <?php endforeach; ?>
  </select>
  <input type="date" name="due_at" required>
  <button type="submit">استعارة</button>
</form>
</div></body></html>
