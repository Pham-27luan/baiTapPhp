<?php
$notice = '';
$noticeType = 'success';
$fullName = '';
$studentCode = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/db_connect.php';

    $fullName = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $studentCode = isset($_POST['student_code']) ? trim($_POST['student_code']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    if ($fullName === '' || $studentCode === '' || $email === '') {
        $notice = 'Vui lòng nhập đầy đủ thông tin.';
        $noticeType = 'danger';
    } else {
        $checkSql = 'SELECT id FROM students WHERE student_code = ? OR email = ? LIMIT 1';
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([$studentCode, $email]);

        if ($checkStmt->fetch()) {
            $notice = 'Mã SV hoặc Email đã tồn tại.';
            $noticeType = 'danger';
        } else {
            $insertSql = 'INSERT INTO students (fullname, student_code, email) VALUES (?, ?, ?)';
            $insertStmt = $pdo->prepare($insertSql);
            $insertStmt->execute([$fullName, $studentCode, $email]);

            $notice = 'Thêm sinh viên thành công!';
            $noticeType = 'success';
        }
    }
}

$fullNameSafe = htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8');
$studentCodeSafe = htmlspecialchars($studentCode, ENT_QUOTES, 'UTF-8');
$emailSafe = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Source Sans 3", sans-serif;
            background: #f4f6f9;
        }
        .page-card {
            border-radius: 16px;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Thêm sinh viên</h1>
                <p class="text-muted mb-0">Nhập đầy đủ thông tin bên dưới.</p>
            </div>
            <a href="list_students.php" class="btn btn-outline-dark">Danh sách sinh viên</a>
        </div>

        <div class="card page-card shadow-sm border-0">
            <div class="card-body p-4">
                <form method="post" action="" class="row g-3">
                    <div class="col-md-12">
                        <label for="full_name" class="form-label">Họ tên</label>
                        <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo $fullNameSafe; ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="student_code" class="form-label">Mã SV</label>
                        <input type="text" id="student_code" name="student_code" class="form-control" value="<?php echo $studentCodeSafe; ?>">
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" id="email" name="email" class="form-control" value="<?php echo $emailSafe; ?>">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">Thêm mới</button>
                    </div>
                </form>

                <?php if ($notice !== ''): ?>
                    <div class="alert alert-<?php echo $noticeType; ?> mt-3 mb-0"><?php echo $notice; ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
