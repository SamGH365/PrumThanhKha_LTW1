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
$error = "";

$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword !== '') {
        $sql = "SELECT * FROM students WHERE fullname LIKE :keyword";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':keyword' => '%' . $keyword . '%'
        ]);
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
    }

} catch (PDOException $e) {
    $error = "Lỗi kết nối hoặc truy vấn: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}

$pageTitle = "Tìm kiếm sinh viên - PDO";
require_once __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="/PrumThanhKha_LTW1/Lab4/assets/css/bootstrap.min.css">

<div class="container my-4">
    <h4 class="mb-3 fw-bold">DANH SÁCH SINH VIÊN</h4>

    <form method="GET" action="" class="row g-2 mb-3">
        <div class="col-md-10">
            <input type="text" name="keyword" class="form-control" 
                   placeholder="Nhập họ tên sinh viên..." 
                   value="<?= htmlspecialchars($keyword) ?>">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Tìm kiếm</button>
        </div>
    </form>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php else: ?>
        <p class="text-muted">Tìm thấy <?= count($students) ?> sinh viên</p>

        <table class="table table-hover table-bordered">
            <thead class="table-light">
                <tr>
                    <th>STT</th>
                    <th>Mã SV</th>
                    <th>Họ tên</th>
                    <th>Điện thoại</th>
                    <th>Giới tính</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($students) > 0): ?>
                    <?php foreach ($students as $index => $sv): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= htmlspecialchars($sv->studentCode ?? $sv->studentcode ?? '') ?></td>
                            <td><?= htmlspecialchars($sv->fullName ?? $sv->fullname ?? '') ?></td>
                            <td><?= htmlspecialchars($sv->phone ?? '') ?></td>
                            <td><?= htmlspecialchars($sv->gender ?? '') ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">Không tìm thấy sinh viên phù hợp.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
