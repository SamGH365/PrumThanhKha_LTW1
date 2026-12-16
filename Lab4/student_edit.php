<?php
require_once __DIR__ . "/dao/StudentDAO.php";
require_once __DIR__ . "/models/Student.php";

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

if ($student === null) {
    header("Location: student_index.php");
    exit;
}

$errors = [];

// Khởi tạo giá trị hiển thị mặc định từ bản ghi hiện tại trong CSDL
$formData = [
    "studentCode" => (string)($student->studentCode ?? ""),
    "fullName"    => (string)($student->fullName ?? ""),
    "phone"       => (string)($student->phone ?? ""),
    "gender"      => (string)($student->gender ?? "Nam"),
];

if (!function_exists("e")) {
    function e(mixed $value): string
    {
        return htmlspecialchars((string)($value ?? ""), ENT_QUOTES, "UTF-8");
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $formData["studentCode"] = trim($_POST["studentCode"] ?? "");
    $formData["fullName"]    = trim($_POST["fullName"] ?? "");
    $formData["phone"]       = trim($_POST["phone"] ?? "");
    $formData["gender"]      = trim($_POST["gender"] ?? "");

    // Validation tương tự chức năng thêm sinh viên
    if ($formData["studentCode"] === "") {
        $errors[] = "Vui lòng nhập mã sinh viên.";
    }

    if ($formData["fullName"] === "") {
        $errors[] = "Vui lòng nhập họ và tên.";
    }

    if ($formData["phone"] !== "" && !preg_match('/^[0-9]{9,15}$/', $formData["phone"])) {
        $errors[] = "Số điện thoại chỉ gồm chữ số (9 - 15 số).";
    }

    if (!in_array($formData["gender"], ["Nam", "Nữ", "Khác"], true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }
    if (empty($errors)) {
        $updatedStudent = new Student(
            $formData["studentCode"],
            $formData["fullName"],
            $formData["phone"],
            $formData["gender"]
        );
        $updatedStudent->id = $id;

        if ($studentDAO->update($updatedStudent)) {
            header("Location: student_index.php");
            exit;
        } else {
            $errors[] = "Cập nhật sinh viên thất bại! Vui lòng kiểm tra lại dữ liệu.";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>

<main class="container my-4 flex-grow-1">
    <h2 class="mb-4">Cập nhật sinh viên</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="student_edit.php?id=<?= $id ?>">
        <div class="mb-3">
            <label for="studentCode" class="form-label">Mã sinh viên</label>
            <input
                type="text"
                id="studentCode"
                name="studentCode"
                class="form-control"
                value="<?= e($formData["studentCode"]) ?>"
                required>
        </div>

        <div class="mb-3">
            <label for="fullName" class="form-label">Họ và tên</label>
            <input
                type="text"
                id="fullName"
                name="fullName"
                class="form-control"
                value="<?= e($formData["fullName"]) ?>"
                required>
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Số điện thoại</label>
            <input
                type="text"
                id="phone"
                name="phone"
                class="form-control"
                value="<?= e($formData["phone"]) ?>">
        </div>

        <div class="mb-3">
            <label for="gender" class="form-label">Giới tính</label>
            <select id="gender" name="gender" class="form-select">
                <option value="Nam" <?= $formData["gender"] === "Nam" ? "selected" : "" ?>>Nam</option>
                <option value="Nữ" <?= $formData["gender"] === "Nữ" ? "selected" : "" ?>>Nữ</option>
                <option value="Khác" <?= $formData["gender"] === "Khác" ? "selected" : "" ?>>Khác</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Lưu thay đổi</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</main>

<?php require_once __DIR__ . "/includes/footer.php"; ?>