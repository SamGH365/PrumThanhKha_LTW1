<?php require __DIR__ . "/includes/header.php"; 
 require_once __DIR__ . "/classes/student.php"; 
$students = [
    new Student("SV001", "Nguyễn Văn A", "Nam", 2005, 8.5, 9, 7.5),
    new Student("SV002", "Trần Thị B", "Nữ", 2004, 9, 8, 9.5),
    new Student("SV003", "Lê Văn C", "Nam", 2005, 7.5, 8, 8.5),
    new Student("SV004", "Phạm Thị D", "Nữ", 2006, 6.5, 7.5, 8),
    new Student("SV005", "Hoàng Văn E", "Nam", 2005, 8, 8.5, 9),
    new student("SV006", "Nguyễn Thị F", "Nữ", 2004, 7.0, 8.0, 8.5),
    new student("SV007", "Đỗ Văn G", "Nam", 2006, 9.0, 9.5, 8.0),
    new student("SV008", "Vũ Thị H", "Nữ", 2005, 8.5, 7.5, 9.0),
    new student("SV009", "Bùi Văn I", "Nam", 2004, 6.0, 7.0, 8.0),
    new student("SV010", "Đặng Thị K", "Nữ", 2006, 9.5, 9.0, 9.5)
];
?>
<main class="flex-fill py-3 ">
    <div class="container">
        <h2 class="h4 fw-semibold mb-3">Danh sách sinh viên</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Mã SV</th>
                        <th>Họ tên</th>
                        <th>Giới tính</th>
                        <th>Năm sinh</th>
                        <th>Tuổi</th>
                        <th>HTML</th>
                        <th>CSS</th>
                        <th>PHP</th>
                        <th>Tổng điểm</th>
                        <th>Xếp loại</th>
                        <th>Học bổng</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($students as $sv): ?>
                        <?php $sv->showInfo(); ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>