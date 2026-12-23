<?php
require_once __DIR__ . '/../models/Student.php';

$host = "localhost";
$port = 3306;
$database = "prumthanhkha_mydb1";
$username = "root";
$password = "";

$conn = null;
$stmt = null;
$students = [];
$studentIds = [];
$editStudent = null;
$editId = 0;

$message = "";
$messageType = "success";

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
$action = isset($_GET['action']) ? $_GET['action'] : '';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $formAction = $_POST['form_action'] ?? '';

        if ($formAction === 'add') {
            $studentcode = trim($_POST['studentcode'] ?? '');
            $fullname = trim($_POST['fullname'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $gender = $_POST['gender'] ?? 'Nam';

            if ($studentcode === '' || $fullname === '') {
                $message = "Mã sinh viên và Họ tên không được để trống!";
                $messageType = "danger";
            } else {
                $sv = new Student($studentcode, $fullname, $phone, $gender);

                $sql = "INSERT INTO students (studentcode, fullname, phone, gender) 
                        VALUES (:studentcode, :fullname, :phone, :gender)";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':studentcode' => $sv->studentCode ?? $sv->studentcode ?? $studentcode,
                    ':fullname'    => $sv->fullName ?? $sv->fullname ?? $fullname,
                    ':phone'       => $sv->phone ?? $phone,
                    ':gender'      => $sv->gender ?? $gender
                ]);

                $message = "Thêm sinh viên mới thành công!";
                $messageType = "success";
            }
        } elseif ($formAction === 'edit') {
            $id = (int)($_POST['id'] ?? 0);
            $studentcode = trim($_POST['studentcode'] ?? '');
            $fullname = trim($_POST['fullname'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $gender = $_POST['gender'] ?? 'Nam';

            if ($id <= 0 || $studentcode === '' || $fullname === '') {
                $message = "Dữ liệu cập nhật không hợp lệ!";
                $messageType = "danger";
            } else {
                $sv = new Student($studentcode, $fullname, $phone, $gender);

                $sql = "UPDATE students 
                        SET studentcode = :studentcode, fullname = :fullname, phone = :phone, gender = :gender 
                        WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([
                    ':studentcode' => $sv->studentCode ?? $sv->studentcode ?? $studentcode,
                    ':fullname'    => $sv->fullName ?? $sv->fullname ?? $fullname,
                    ':phone'       => $sv->phone ?? $phone,
                    ':gender'      => $sv->gender ?? $gender,
                    ':id'          => $id
                ]);

                $message = "Cập nhật thông tin sinh viên thành công!";
                $messageType = "success";
            }
        } elseif ($formAction === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $sql = "DELETE FROM students WHERE id = :id";
                $stmt = $conn->prepare($sql);
                $stmt->execute([':id' => $id]);

                $message = "Xóa sinh viên thành công!";
                $messageType = "success";
            }
        }
    }

    if ($action === 'edit' && isset($_GET['id'])) {
        $editId = (int)$_GET['id'];
        $sqlEdit = "SELECT * FROM students WHERE id = :id";
        $stmt = $conn->prepare($sqlEdit);
        $stmt->execute([':id' => $editId]);
        $rowEdit = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($rowEdit) {
            $editStudent = new Student(
                $rowEdit['studentcode'],
                $rowEdit['fullname'],
                $rowEdit['phone'],
                $rowEdit['gender']
            );
        }
    }

    if ($keyword !== '') {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':keyword' => '%' . $keyword . '%']);
    } else {
        $sql = "SELECT * FROM students";
        $stmt = $conn->query($sql);
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        $students[] = new Student(
            $row['studentcode'],
            $row['fullname'],
            $row['phone'],
            $row['gender']
        );
        $studentIds[] = $row['id'];
    }

} catch (PDOException $e) {
    $message = "Lỗi cơ sở dữ liệu: " . $e->getMessage();
    $messageType = "danger";
} finally {
    $stmt = null;
    $conn = null;
}

$pageTitle = "Quản lý sinh viên - PDO CRUD";
require_once __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/PrumThanhKha_LTW1/Lab4/assets/css/bootstrap.min.css">

<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">DANH SÁCH SINH VIÊN</h4>
        <a href="test-pdo4.php?action=add" class="btn btn-success">+ Thêm sinh viên</a>
    </div>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?= $messageType ?>" role="alert">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($action === 'add' || ($action === 'edit' && $editStudent !== null)): ?>
        <?php
        $isEdit = ($action === 'edit' && $editStudent !== null);
        $valCode = $isEdit ? ($editStudent->studentCode ?? $editStudent->studentcode ?? '') : '';
        $valName = $isEdit ? ($editStudent->fullName ?? $editStudent->fullname ?? '') : '';
        $valPhone = $isEdit ? ($editStudent->phone ?? '') : '';
        $valGender = $isEdit ? ($editStudent->gender ?? 'Nam') : 'Nam';
        ?>
        <div class="card mb-4 border-primary">
            <div class="card-header bg-primary text-white fw-bold">
                <?= $isEdit ? 'CẬP NHẬT THÔNG TIN SINH VIÊN' : 'THÊM SINH VIÊN MỚI' ?>
            </div>
            <div class="card-body">
                <form method="POST" action="test-pdo4.php">
                    <input type="hidden" name="form_action" value="<?= $isEdit ? 'edit' : 'add' ?>">
                    <?php if ($isEdit): ?>
                        <input type="hidden" name="id" value="<?= $editId ?>">
                    <?php endif; ?>

                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Mã SV</label>
                            <input type="text" name="studentcode" class="form-control" required
                                   value="<?= htmlspecialchars($valCode) ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Họ tên</label>
                            <input type="text" name="fullname" class="form-control" required
                                   value="<?= htmlspecialchars($valName) ?>">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Điện thoại</label>
                            <input type="text" name="phone" class="form-control"
                                   value="<?= htmlspecialchars($valPhone) ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">Giới tính</label>
                            <select name="gender" class="form-select">
                                <option value="Nam" <?= $valGender === 'Nam' ? 'selected' : '' ?>>Nam</option>
                                <option value="Nữ" <?= $valGender === 'Nữ' ? 'selected' : '' ?>>Nữ</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <?= $isEdit ? 'Lưu thay đổi' : 'Thêm mới' ?>
                        </button>
                        <a href="test-pdo4.php" class="btn btn-secondary">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <form method="GET" action="test-pdo4.php" class="row g-2 mb-3">
        <div class="col-md-10">
            <input type="text" name="keyword" class="form-control" 
                   placeholder="Nhập họ tên sinh viên..." 
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
        </div>
    </form>

    <p class="text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table table-hover table-bordered align-middle">
        <thead class="table-light">
            <tr>
                <th>STT</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th>Điện thoại</th>
                <th>Giới tính</th>
                <th style="width: 140px;">Thao tác</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($students) > 0): ?>
                <?php foreach ($students as $index => $sv): ?>
                    <?php $currentId = $studentIds[$index]; ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= htmlspecialchars($sv->studentCode ?? $sv->studentcode ?? '') ?></td>
                        <td><?= htmlspecialchars($sv->fullName ?? $sv->fullname ?? '') ?></td>
                        <td><?= htmlspecialchars($sv->phone ?? '') ?></td>
                        <td><?php echo htmlspecialchars($sv->gender ?? ''); ?></td>
                        <td>
                            <a href="test-pdo4.php?action=edit&id=<?php echo $currentId; ?>" class="btn btn-warning btn-sm">Sửa</a>
                            <form method="POST" action="test-pdo4.php" style="display:inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sinh viên này không?');">
                                <input type="hidden" name="form_action" value="delete">
                                <input type="hidden" name="id" value="<?php echo $currentId; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Không tìm thấy sinh viên phù hợp.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>