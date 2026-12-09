<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Danh sach khoa hoc</h3>
  <?php if (in_array($currentUser['role_name'], ['Admin', 'Manager'], true)): ?>
    <a href="/courses/create" class="btn btn-primary">+ Them khoa hoc</a>
  <?php endif; ?>
</div>
<div class="card shadow-sm">
  <table class="table table-striped mb-0">
    <thead class="table-dark">
      <tr><th>Ma</th><th>Ten khoa hoc</th><th>Tin chi</th><th>Giang vien</th><th>Si so toi da</th></tr>
    </thead>
    <tbody>
      <?php foreach ($courses as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['course_code'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($c['title'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= (int)$c['credits'] ?></td>
        <td><?= htmlspecialchars($c['lecturer_name'] ?? 'Chua phan cong', ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= (int)$c['max_students'] ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
