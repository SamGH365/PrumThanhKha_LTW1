### 1. Phân biệt MySQL và phpMyAdmin
- **MySQL**: Hệ quản trị cơ sở dữ liệu quan hệ (RDBMS) chạy dưới dạng dịch vụ nền, chịu trách nhiệm lưu trữ, truy vấn và bảo toàn dữ liệu bằng SQL.
- **phpMyAdmin**: Ứng dụng web (viết bằng PHP) đóng vai trò giao diện quản trị trực quan cho MySQL/MariaDB trên trình duyệt (tạo DB, chạy SQL, Import/Export).

### 2. Phân biệt Database, Table, Record và Field
- **Database**: Tập hợp các bảng và đối tượng liên quan (ví dụ: `prumthanhkha_mydb1`).
- **Table**: Cấu trúc lưu trữ dữ liệu theo hàng và cột (ví dụ: `students`).
- **Record (Row)**: Một bản ghi/dòng dữ liệu cụ thể (ví dụ: thông tin của 1 sinh viên).
- **Field (Column)**: Một thuộc tính/cột dữ liệu của bản ghi (ví dụ: `id`, `name`, `email`).

### 3. Giải thích `PRIMARY KEY`, `AUTO_INCREMENT` và `UNIQUE`
- **`PRIMARY KEY`**: Khóa chính định danh duy nhất mỗi bản ghi trong bảng, không chấp nhận `NULL`; mỗi bảng thường có một khóa chính.
- **`AUTO_INCREMENT`**: Tự động tăng giá trị số nguyên cho cột (thường đi kèm `PRIMARY KEY`) mỗi khi thêm bản ghi mới.
- **`UNIQUE`**: Ràng buộc đảm bảo giá trị trong cột (hoặc nhóm cột) không được trùng lặp giữa các bản ghi, nhưng có thể khác khóa chính.

### 4. Phân biệt MySQLi Procedural và MySQLi Object-Oriented
- **MySQLi Procedural**: Gọi qua các hàm thủ tục, truyền biến kết nối vào tham số đầu (ví dụ: `mysqli_connect()`, `mysqli_prepare()`).
- **MySQLi Object-Oriented**: Làm việc qua đối tượng `mysqli` và `mysqli_stmt` với cú pháp `->` (ví dụ: `new mysqli()`, `$conn->prepare()`), dễ tổ chức trong mô hình DAO như `Database.php` và `StudentDAO.php`.

### 5. Phân biệt `fetch_assoc()` và `fetch_all()`
- **`fetch_assoc()`**: Lấy **1 dòng** tiếp theo dưới dạng mảng kết hợp (`['col' => value]`); thường dùng trong vòng lặp `while`.
- **`fetch_all()`**: Lấy **toàn bộ** tập kết quả cùng lúc thành mảng (mặc định `MYSQLI_NUM`, hoặc `MYSQLI_ASSOC` khi truyền tham số), tiện cho danh sách nhỏ nhưng tốn bộ nhớ hơn nếu dữ liệu lớn.

### 6. Mục đích của Export và Import cơ sở dữ liệu
- **Export**: Xuất cấu trúc bảng và dữ liệu ra file (thường là `.sql`) để sao lưu, chia sẻ hoặc nộp bài.
- **Import**: Nạp lại file `.sql` vào MySQL để khôi phục dữ liệu hoặc dựng môi trường giống nhau trên máy khác.
## Nhận xét sự giống và khác nhau khi dùng PDO với MySQL và SQLite

### 1. Điểm giống nhau
- **Cú pháp khởi tạo và xử lý lỗi:** Đều khởi tạo thông qua đối tượng `new PDO(...)`, dùng chung cách thiết lập chế độ ngoại lệ (`PDO::ATTR_ERRMODE`, `PDO::ERRMODE_EXCEPTION`) và khối `try...catch...finally`.
- **Phương thức truy vấn dữ liệu:** Các phương thức thực thi và lấy dữ liệu như `query()`, `prepare()`, `execute()`, `fetch()`, `fetchAll(PDO::FETCH_ASSOC)` hoàn toàn giống nhau.
- **Đóng kết nối:** Đều giải phóng tài nguyên bằng cách gán `$stmt = null; $conn = null;`.

### 2. Điểm khác nhau

| Tiêu chí | MySQL | SQLite |
| :--- | :--- | :--- |
| **Chuỗi kết nối (DSN)** | `mysql:host=...;port=...;dbname=...;charset=utf8mb4` | `sqlite:đường_dẫn_tới_file.sqlite` |
| **Thông tin xác thực** | Bắt buộc truyền `$username` và `$password` khi khởi tạo `PDO` | Không cần `$username` và `$password` |
| **Kiến trúc lưu trữ** | Chạy theo mô hình Client - Server (cần dịch vụ MySQL Server) | Lưu trữ trực tiếp trong một file duy nhất trên ổ đĩa |
