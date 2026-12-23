<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$dao = new StudentDAO();
$error = "";

// Lấy ID từ GET (khi mở trang xác nhận) hoặc POST (khi bấm xác nhận xóa)
$rawId = $_SERVER["REQUEST_METHOD"] === "POST"
    ? ($_POST["id"] ?? ($_GET["id"] ?? null))
    : ($_GET["id"] ?? null);

$id = filter_var($rawId, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

if ($id === false || $id === null) {
    require_once __DIR__ . "/includes/header.php";
    ?>
    <main class="container my-4 flex-grow-1">
        <div class="alert alert-danger">ID sinh viên không hợp lệ!</div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại danh sách</a>
    </main>
    <?php
    require_once __DIR__ . "/includes/footer.php";
    exit;
}

$student = $dao->getById((int)$id);

if ($student === null) {
    require_once __DIR__ . "/includes/header.php";
    ?>
    <main class="container my-4 flex-grow-1">
        <div class="alert alert-warning">Không tìm thấy sinh viên cần xóa!</div>
        <a href="student_index.php" class="btn btn-secondary">Quay lại danh sách</a>
    </main>
    <?php
    require_once __DIR__ . "/includes/footer.php";
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    try {
        if ($dao->delete((int)$id)) {
            header("Location: student_index.php");
            exit;
        }
        $error = "Xóa sinh viên thất bại! Vui lòng thử lại.";
    } catch (mysqli_sql_exception $e) {
        $error = "Lỗi cơ sở dữ liệu khi xóa sinh viên!";
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-4 flex-grow-1">
    <h2 class="mb-4">Xác nhận xóa sinh viên</h2>

    <?php if ($error !== ""): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <p class="mb-2"><strong>Mã sinh viên:</strong> <?= htmlspecialchars($student->studentCode ?? "", ENT_QUOTES, "UTF-8") ?></p>
            <p class="mb-2"><strong>Họ tên:</strong> <?= htmlspecialchars($student->fullName ?? "", ENT_QUOTES, "UTF-8") ?></p>
            <p class="mb-2"><strong>Số điện thoại:</strong> <?= htmlspecialchars($student->phone ?? "", ENT_QUOTES, "UTF-8") ?></p>
            <p class="mb-0"><strong>Giới tính:</strong> <?= htmlspecialchars($student->gender ?? "", ENT_QUOTES, "UTF-8") ?></p>
        </div>
    </div>

    <form method="POST" action="student_delete.php" class="d-flex gap-2"
          onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này không?');">
        <input type="hidden" name="id" value="<?= (int)$id ?>">
        <button type="submit" class="btn btn-danger">Xác nhận xóa</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>