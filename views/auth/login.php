<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h4 class="mb-3">Dang nhap he thong</h4>
        <form method="POST" action="/login">
          <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required placeholder="admin@ltw.edu.vn">
          </div>
          <div class="mb-3">
            <label class="form-label">Mat khau</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Dang nhap</button>
        </form>
        <div class="mt-3 text-center">
          <a href="/register">Chua co tai khoan? Dang ky</a>
        </div>
      </div>
    </div>
  </div>
</div>
