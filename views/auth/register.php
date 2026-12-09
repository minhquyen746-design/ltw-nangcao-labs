<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-3">Dang ky tai khoan</h4>
        <form method="POST" action="/register">
          <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
          <div class="mb-3">
            <label class="form-label">Ho va ten</label>
            <input type="text" name="full_name" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Mat khau (>= 6 ky tu)</label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
          <button type="submit" class="btn btn-success w-100">Dang ky</button>
        </form>
        <div class="mt-3 text-center"><a href="/login">Quay lai dang nhap</a></div>
      </div>
    </div>
  </div>
</div>
