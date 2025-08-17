<h2>الاستعارات</h2>
<div class="table-container">
<table>
  <tr><th>#</th><th>المستخدم</th><th>الكتاب</th><th>تاريخ الاستعارة</th><th>تاريخ الاستحقاق</th><th>الإرجاع</th><th>غرامة</th><th>إجراء</th></tr>
  <?php foreach($loans as $l): ?>
    <tr>
      <td><?= htmlspecialchars($l['id']) ?></td>
      <td><?= htmlspecialchars($l['user']) ?></td>
      <td><?= htmlspecialchars($l['book']) ?></td>
      <td><?= htmlspecialchars($l['borrowed_at']) ?></td>
      <td><?= htmlspecialchars($l['due_at']) ?></td>
      <td><?= htmlspecialchars($l['returned_at'] ?? '-') ?></td>
      <td><?= htmlspecialchars($l['late_fee']) ?></td>
      <td>
        <?php if (!$l['returned_at']): ?>
          <form method="POST" action="/loans/return" onsubmit="return confirm('تأكيد الإرجاع؟');">
            <input type="hidden" name="loan_id" value="<?= (int)$l['id'] ?>">
            <button type="submit">إرجاع</button>
          </form>
        <?php else: ?>—
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</div>
</div></body></html>
