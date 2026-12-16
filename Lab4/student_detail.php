<?php
require_once __DIR__ . "/dao/StudentDAO.php";
if (!isset($_GET["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_GET["id"];
if ($id <= 0) {
    header("Location: student_index.php");
    exit;
}

$studentDAO = new StudentDAO();
$student = $studentDAO->getById($id);

function e($value): string
{
    return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
}

require_once __DIR__ . "/includes/header.php";
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">
    <main class="container my-5 flex-grow-1">
        <section class="mb-5">
            <?php if ($student === null): ?>
                <div class="alert alert-warning">
                    Không tìm thấy thông tin sinh viên!
                </div>
            <?php else: ?>
                <h2 class="mb-4">Chi tiết sinh viên</h2>
                <table class="table table-bordered">
                    <tr>
                        <th width="200">Mã sinh viên</th>
                        <td><?= e($student->studentCode) ?></td>
                    </tr>
                    <tr>
                        <th>Họ và tên</th>
                        <td><?= e($student->fullName) ?></td>
                    </tr>
                    <tr>
                        <th>Số điện thoại</th>
                        <td><?= e($student->phone) ?></td>
                    </tr>
                    <tr>
                        <th>Giới tính</th>
                        <td><?= e($student->gender) ?></td>
                    </tr>
                </table>
            <?php endif; ?>

            <a href="student_index.php" class="btn btn-secondary">
                Quay lại
            </a>
        </section>
    </main>

    <?php
    require_once __DIR__ . "/includes/footer.php";
    ?>
</body>

</html>