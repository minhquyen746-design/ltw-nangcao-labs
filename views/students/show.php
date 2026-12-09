<div class="card shadow-sm">
  <div class="card-body">
    <h4>Chi tiet sinh vien</h4>
    <p><strong>Ma SV:</strong> <?= htmlspecialchars($student['student_code'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Ho ten:</strong> <?= htmlspecialchars($student['full_name'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Email:</strong> <?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>SDT:</strong> <?= htmlspecialchars($student['phone'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>CCCD:</strong> <?= htmlspecialchars($student['national_id'], ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>GPA:</strong> <?= number_format((float)$student['gpa'], 2) ?></p>
    <a href="/students" class="btn btn-secondary">Quay lai</a>
  </div>
</div>
