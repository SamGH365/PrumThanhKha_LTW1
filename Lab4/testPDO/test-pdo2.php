<?php
// 1. Nạp lớp Student từ thư mục models
require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../includes/header.php';

$host = "localhost";
$port = 3306;
$database = "prumthanhkha_mydb1"; // Đổi thành tên DB thực tế của bạn
$username = "root";
$password = "";

$conn = null;
$stmt = null;
$students = [];
$error = "";

// Lấy từ khóa tìm kiếm bằng phương thức GET
$keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';

try {
    // 2. Kết nối MySQL bằng PDO
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 3. Truy vấn dữ liệu sử dụng Named Parameter (:keyword)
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

    // 4. Chuyển đổi kết quả truy vấn thành mảng đối tượng Student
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
    // 5. Đóng kết nối
    $stmt = null;
    $conn = null;
}

// Nhúng Header có sẵn (sửa lại đường dẫn nếu thư mục includes nằm ở cấp khác)
?>

<main class="container my-4">
    <h4 class="mb-3 fw-bold">DANH SÁCH SINH VIÊN</h4>

    <!-- Form tìm kiếm sử dụng phương thức GET -->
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
                            <td><?= htmlspecialchars($sv->studentCode) ?></td>
                            <td><?= htmlspecialchars($sv->fullName) ?></td>
                            <td><?= htmlspecialchars($sv->phone) ?></td>
                            <td><?= htmlspecialchars($sv->gender) ?></td>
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
</main>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
