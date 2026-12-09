<?php $isEdit = !empty($student); ?>
<div class="card shadow-sm">
  <div class="card-body">
    <h4><?= $isEdit ? 'Cap nhat sinh vien' : 'Them sinh vien moi' ?></h4>
    <form method="POST" action="<?= $isEdit ? '/students/update' : '/students/store' ?>">
      <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <?php if ($isEdit): ?>
        <input type="hidden" name="id" value="<?= (int)$student['id'] ?>">
      <?php endif; ?>
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Ma SV</label>
          <input type="text" name="student_code" class="form-control" required value="<?= htmlspecialchars($student['student_code'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-8">
          <label class="form-label">Ho ten</label>
          <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($student['full_name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($student['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">SDT (10 so)</label>
          <input type="text" name="phone" class="form-control" required value="<?= htmlspecialchars($student['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label">CCCD</label>
          <input type="text" name="national_id" class="form-control" required value="<?= htmlspecialchars($student['national_id'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label">Lop</label>
          <select name="class_id" class="form-select">
            <?php foreach ($classes as $c): ?>
              <option value="<?= (int)$c['id'] ?>" <?= ((int)($student['class_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['code'] . ' - ' . $c['name'], ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6">
          <label class="form-label">GPA (0.0 - 4.0)</label>
          <input type="number" step="0.01" min="0" max="4" name="gpa" class="form-control" value="<?= htmlspecialchars((string)($student['gpa'] ?? '0.00'), ENT_QUOTES, 'UTF-8') ?>">
        </div>
      </div>
      <div class="mt-3">
        <button class="btn btn-primary" type="submit">Luu</button>
        <a href="/students" class="btn btn-secondary">Huy</a>
      </div>
    </form>
  </div>
</div>
