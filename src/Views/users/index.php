<h2>المستخدمون</h2>
<div class="form-container">
  <form method="POST" action="/users/store">
    <h3>إضافة مستخدم</h3>
    <input name="name" required placeholder="الاسم">
    <input type="email" name="email" required placeholder="البريد">
    <button type="submit">حفظ</button>
  </form>
</div>

<div class="table-container">
<table>
  <tr><th>#</th><th>الاسم</th><th>البريد</th><th>إجراءات</th></tr>
  <?php foreach($users as $u): ?>
    <tr>
      <td><?= htmlspecialchars($u['id']) ?></td>
      <td><?= htmlspecialchars($u['name']) ?></td>
      <td><?= htmlspecialchars($u['email']) ?></td>
      <td>
        <form method="POST" action="/users/delete" onsubmit="return confirm('حذف المستخدم؟');">
          <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
          <button type="submit">حذف</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
</div></body></html>
