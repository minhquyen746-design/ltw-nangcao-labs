<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Quan ly Dao tao - PHP OOP</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/dashboard">LTW Dao Tao OOP</a>
    <?php if (!empty($currentUser)): ?>
      <div class="navbar-nav me-auto">
        <a class="nav-link" href="/dashboard">Dashboard</a>
        <?php if (in_array($currentUser['role_name'], ['Admin', 'Manager', 'Lecturer', 'Student'], true)): ?>
          <a class="nav-link" href="/students">Sinh vien</a>
        <?php endif; ?>
        <a class="nav-link" href="/courses">Khoa hoc</a>
        <a class="nav-link" href="/enrollments">Dang ky & Diem</a>
        <?php if (in_array($currentUser['role_name'], ['Admin', 'Manager'], true)): ?>
          <a class="nav-link" href="/audit">Audit & Backup</a>
        <?php endif; ?>
      </div>
      <div class="d-flex align-items-center text-white gap-3">
        <span class="small"><?= htmlspecialchars($currentUser['full_name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($currentUser['role_name'], ENT_QUOTES, 'UTF-8') ?>)</span>
        <form method="POST" action="/logout" class="m-0">
          <input type="hidden" name="_csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
          <button class="btn btn-sm btn-outline-light" type="submit">Dang xuat</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</nav>
<div class="container">
<?php if (!empty($flashSuccess)): ?>
  <div class="alert alert-success"><?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if (!empty($flashError)): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
