<div class="card shadow-sm">
  <div class="card-body">
    <h4>Them khoa hoc</h4>
    <form method="POST" action="/courses/store">
      <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <div class="mb-3"><label class="form-label">Ma khoa hoc</label><input type="text" name="course_code" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Ten khoa hoc</label><input type="text" name="title" class="form-control" required></div>
      <div class="mb-3"><label class="form-label">Tin chi</label><input type="number" name="credits" class="form-control" value="3"></div>
      <div class="mb-3">
        <label class="form-label">Giang vien</label>
        <select name="lecturer_id" class="form-select">
          <option value="">-- Chon --</option>
          <?php foreach ($lecturers as $l): ?>
            <option value="<?= (int)$l['id'] ?>"><?= htmlspecialchars($l['full_name'], ENT_QUOTES, 'UTF-8') ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3"><label class="form-label">Si so toi da</label><input type="number" name="max_students" class="form-control" value="40"></div>
      <button class="btn btn-primary" type="submit">Luu</button>
      <a href="/courses" class="btn btn-secondary">Huy</a>
    </form>
  </div>
</div>
