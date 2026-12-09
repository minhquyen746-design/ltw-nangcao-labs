<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Nhat ky he thong (Audit Logs)</h3>
  <?php if ($currentUser['role_name'] === 'Admin'): ?>
  <form method="POST" action="/audit/backup" class="m-0">
    <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <button class="btn btn-warning" type="submit">Sao luu Database (.sql)</button>
  </form>
  <?php endif; ?>
</div>
<div class="card shadow-sm">
  <table class="table table-sm table-striped mb-0">
    <thead class="table-dark">
      <tr><th>Thoi gian</th><th>User</th><th>Hanh dong</th><th>Bang</th><th>IP</th><th>Chi tiet</th></tr>
    </thead>
    <tbody>
      <?php foreach ($logs as $l): ?>
      <tr>
        <td><?= htmlspecialchars($l['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($l['user_email'] ?? 'System', ENT_QUOTES, 'UTF-8') ?></td>
        <td><span class="badge bg-secondary"><?= htmlspecialchars($l['action'], ENT_QUOTES, 'UTF-8') ?></span></td>
        <td><?= htmlspecialchars($l['target_table'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($l['ip_address'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($l['details'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
