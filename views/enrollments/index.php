<h3>Dang ky khoa hoc & Cham diem</h3>
<div class="card shadow-sm mb-4">
  <div class="card-body">
    <form method="POST" action="/enrollments/store" class="row g-2 align-items-end">
      <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <?php if ($currentUser['role_name'] !== 'Student'): ?>
      <div class="col-md-5">
        <label class="form-label">Sinh vien</label>
        <select name="student_id" class="form-select">
          <?php foreach ($students as $s): ?>
            <option value="<?= (int)$s['id'] ?>"><?= htmlspecialchars($s['student_code'] . ' - ' . $s['full_name'], ENT_QUOTES, 'UTF-8') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
      <div class="col-md-5">
        <label class="form-label">Khoa hoc</label>
        <select name="course_id" class="form-select">
          <?php foreach ($courses as $c): ?>
            <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['course_code'] . ' - ' . $c['title'], ENT_QUOTES, 'UTF-8') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <button class="btn btn-success w-100" type="submit">Dang ky</button>
      </div>
    </form>
  </div>
</div>

<div class="card shadow-sm">
  <table class="table table-striped mb-0">
    <thead class="table-dark">
      <tr><th>Sinh vien</th><th>Khoa hoc</th><th>Trang thai</th><th>Diem</th><th>Cham diem</th></tr>
    </thead>
    <tbody>
      <?php foreach ($enrollments as $e): ?>
      <tr>
        <td><?= htmlspecialchars($e['student_code'] . ' - ' . $e['student_name'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($e['course_code'] . ' - ' . $e['course_title'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= htmlspecialchars($e['status'], ENT_QUOTES, 'UTF-8') ?></td>
        <td><?= $e['score'] !== null ? number_format((float)$e['score'], 2) : '-' ?></td>
        <td>
          <?php if (in_array($currentUser['role_name'], ['Admin', 'Manager', 'Lecturer'], true)): ?>
          <form method="POST" action="/enrollments/grade" class="d-flex gap-1 m-0">
            <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="enrollment_id" value="<?= (int)$e['id'] ?>">
            <input type="hidden" name="student_id" value="<?= (int)$e['student_id'] ?>">
            <input type="number" step="0.1" min="0" max="10" name="score" class="form-control form-control-sm" style="width:80px" required>
            <button class="btn btn-sm btn-primary" type="submit">Luu</button>
          </form>
          <?php else: ?>
            <span class="text-muted">Chi xem</span>
          <?php endif; ?>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
