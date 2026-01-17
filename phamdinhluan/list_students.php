<?php
require_once __DIR__ . '/db_connect.php';

$alert = '';
$alertType = 'success';
$isEditing = false;
$editId = 0;
$editFullName = '';
$editStudentCode = '';
$editEmail = '';

if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id > 0) {
        $deleteSql = 'DELETE FROM students WHERE id = ?';
        $deleteStmt = $pdo->prepare($deleteSql);
        $deleteStmt->execute([$id]);

        $alert = 'Đã xóa sinh viên.';
        $alertType = 'success';
    }
}

if (isset($_GET['action']) && $_GET['action'] === 'edit') {
    $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($id > 0) {
        $findSql = 'SELECT * FROM students WHERE id = ?';
        $findStmt = $pdo->prepare($findSql);
        $findStmt->execute([$id]);
        $row = $findStmt->fetch();

        if ($row) {
            $isEditing = true;
            $editId = (int)$row['id'];
            $editFullName = $row['fullname'];
            $editStudentCode = $row['student_code'];
            $editEmail = $row['email'];
        } else {
            $alert = 'Không tìm thấy sinh viên.';
            $alertType = 'danger';
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    $editId = (int)$_POST['update_id'];
    $editFullName = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $editStudentCode = isset($_POST['student_code']) ? trim($_POST['student_code']) : '';
    $editEmail = isset($_POST['email']) ? trim($_POST['email']) : '';

    if ($editFullName === '' || $editStudentCode === '' || $editEmail === '') {
        $alert = 'Vui lòng nhập đầy đủ thông tin.';
        $alertType = 'danger';
        $isEditing = true;
    } else {
        $checkSql = 'SELECT id FROM students WHERE (student_code = ? OR email = ?) AND id <> ? LIMIT 1';
        $checkStmt = $pdo->prepare($checkSql);
        $checkStmt->execute([$editStudentCode, $editEmail, $editId]);

        if ($checkStmt->fetch()) {
            $alert = 'Mã SV hoặc Email đã tồn tại.';
            $alertType = 'danger';
            $isEditing = true;
        } else {
            $updateSql = 'UPDATE students SET fullname = ?, student_code = ?, email = ? WHERE id = ?';
            $updateStmt = $pdo->prepare($updateSql);
            $updateStmt->execute([$editFullName, $editStudentCode, $editEmail, $editId]);

            $alert = 'Cập nhật sinh viên thành công!';
            $alertType = 'success';
            $isEditing = false;
        }
    }
}

$listSql = 'SELECT * FROM students ORDER BY id DESC';
$listStmt = $pdo->query($listSql);
$students = $listStmt->fetchAll(PDO::FETCH_ASSOC);

$editFullNameSafe = htmlspecialchars($editFullName, ENT_QUOTES, 'UTF-8');
$editStudentCodeSafe = htmlspecialchars($editStudentCode, ENT_QUOTES, 'UTF-8');
$editEmailSafe = htmlspecialchars($editEmail, ENT_QUOTES, 'UTF-8');
?>
<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh sách sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Source Sans 3", sans-serif;
            background: #f4f6f9;
        }
        .table thead th {
            white-space: nowrap;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-1">Danh sách sinh viên</h1>
                <p class="text-muted mb-0">Quản lý danh sách sinh viên trong hệ thống.</p>
            </div>
            <a href="add_student.php" class="btn btn-outline-dark">Thêm sinh viên</a>
        </div>

        <?php if ($alert !== ''): ?>
            <div class="alert alert-<?php echo $alertType; ?>"><?php echo $alert; ?></div>
        <?php endif; ?>

        <?php if ($isEditing): ?>
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="h5 mb-3">Chỉnh sửa sinh viên</h2>
                    <form method="post" action="" class="row g-3">
                        <input type="hidden" name="update_id" value="<?php echo $editId; ?>">
                        <div class="col-md-12">
                            <label for="full_name" class="form-label">Họ tên</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" value="<?php echo $editFullNameSafe; ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="student_code" class="form-label">Mã SV</label>
                            <input type="text" id="student_code" name="student_code" class="form-control" value="<?php echo $editStudentCodeSafe; ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo $editEmailSafe; ?>">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
                            <a href="list_students.php" class="btn btn-outline-secondary">Hủy</a>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <?php if (count($students) === 0): ?>
            <div class="alert alert-warning">Chưa có sinh viên nào.</div>
        <?php else: ?>
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Họ tên</th>
                                <th>Mã SV</th>
                                <th>Email</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($student['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($student['fullname'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($student['student_code'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td><?php echo htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                                    <td>
                                        <a href="list_students.php?action=edit&id=<?php echo $student['id']; ?>" class="btn btn-sm btn-outline-primary">Sửa</a>
                                        <a href="list_students.php?action=delete&id=<?php echo $student['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa?');">Xóa</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
