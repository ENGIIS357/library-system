<h2>الكتب</h2>
<div class="form-container">
  <form method="POST" action="/books/store">
    <h3>إضافة كتاب</h3>
    <input name="title" required placeholder="العنوان">
    <input name="author" required placeholder="المؤلف">
    <input type="number" name="copies" required placeholder="النسخ">
    <button type="submit">حفظ</button>
  </form>
</div>

<div class="table-container">
<table>
  <tr><th>#</th><th>العنوان</th><th>المؤلف</th><th>النسخ</th><th>إجراءات</th></tr>
  <?php foreach($books as $b): ?>
    <tr>
      <td><?= htmlspecialchars($b['id']) ?></td>
      <td><?= htmlspecialchars($b['title']) ?></td>
      <td><?= htmlspecialchars($b['author']) ?></td>
      <td><?= htmlspecialchars($b['copies']) ?></td>
      <td>
        <form method="POST" action="/books/delete" onsubmit="return confirm('حذف الكتاب؟');">
          <input type="hidden" name="id" value="<?= (int)$b['id'] ?>">
          <button type="submit">حذف</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
</div></body></html>
