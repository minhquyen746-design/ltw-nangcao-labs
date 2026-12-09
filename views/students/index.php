<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Danh sach sinh vien</h3>
  <?php if (in_array($currentUser['role_name'], ['Admin', 'Manager'], true)): ?>
    <a href="/students/create" class="btn btn-primary">+ Them sinh vien</a>
  <?php endif; ?>
</div>
<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-striped mb-0">
      <thead class="table-dark">
        <tr>
          <th>Ma SV</th><th>Ho ten</th><th>Email</th><th>SDT</th><th>CCCD</th><th>Lop</th><th>GPA</th><th>Thao tac</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($students as $s): ?>
        <tr>
          <td><?= htmlspecialchars($s['student_code'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($s['full_name'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($s['email'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($s['phone'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($s['national_id'], ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= htmlspecialchars($s['class_name'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
          <td><?= number_format((float)$s['gpa'], 2) ?></td>
          <td class="d-flex gap-1">
            <a href="/students/show?id=<?= (int)$s['id'] ?>" class="btn btn-sm btn-info text-white">Xem</a>
            <?php if (in_array($currentUser['role_name'], ['Admin', 'Manager'], true)): ?>
              <a href="/students/edit?id=<?= (int)$s['id'] ?>" class="btn btn-sm btn-warning">Sua</a>
              <form method="POST" action="/students/delete" class="m-0">
                <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                <button class="btn btn-sm btn-danger" type="submit">Xoa</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
