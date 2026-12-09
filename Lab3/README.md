### 1. Mục đích và lợi ích của Function
* **Mục đích:** Đóng gói một khối lệnh thực hiện một nhiệm vụ cụ thể (như định dạng giá, tính tổng số lượng, hiển thị bảng sản phẩm) để gọi lại nhiều lần khi cần.
* **Tái sử dụng mã nguồn:** Tránh viết lặp lại cùng một đoạn code ở nhiều nơi, giúp giảm lỗi và tiết kiệm thời gian.
* **Dễ đọc, dễ bảo trì và mở rộng:** Chia nhỏ bài toán thành các hàm rõ ràng; khi cần sửa logic (ví dụ đổi cách định dạng giá), chỉ cần sửa ở một chỗ duy nhất.
* **Tách biệt logic và giao diện:** Giúp code gọn gàng, dễ kiểm soát luồng xử lý trong ứng dụng PHP.

### 2. Các loại Function đã sử dụng
* **Hàm tự định nghĩa (User-defined functions):** Các hàm viết trong `functions/common.php` như `formatPrice()`, `getTotalQuantity()`, `showProductTable()`.
* **Hàm có sẵn của PHP (Built-in functions):** Các hàm như `number_format()`, `htmlspecialchars()`.

### 3. Phân biệt Parameter và Argument
* **Parameter (Tham số):** Biến khai báo trong phần định nghĩa hàm (ví dụ `$price`, `$currency` trong `function formatPrice($price, $currency = "đ")`).
* **Argument (Đối số):** Giá trị thực tế truyền vào khi gọi hàm (ví dụ `formatPrice($product['price'])` truyền giá trị của `$product['price']` cho `$price`).

### 4. Xác định hàm sử dụng tham số mặc định
* Trong bài là `formatPrice($price, $currency = "đ")`, trong đó `$currency = "đ"` là tham số mặc định. Khi gọi hàm mà không truyền tham số thứ hai, PHP tự dùng giá trị `"đ"`; nếu truyền vào giá trị khác thì giá trị truyền vào sẽ thay thế.

### 5. Phân biệt `return` và `echo`
* **`return`:** Trả về giá trị cho nơi gọi hàm để tiếp tục tính toán, gán biến hoặc xử lý thêm (như `formatPrice()` và `getTotalQuantity()`).
* **`echo`:** Xuất trực tiếp chuỗi/HTML ra màn hình trình duyệt ngay tại thời điểm thực thi (như khi in thẻ `<table>` trong `showProductTable()`).

### 6. Lợi ích của việc tổ chức các hàm dùng chung trong file riêng
* Dễ quản lý và tái sử dụng ở nhiều trang (như `index.php`, `about.php`) thông qua `include` hoặc `require`.
* Tránh lặp lại code và giúp sửa đổi logic tập trung tại một file duy nhất (`functions/common.php`).
* Giữ cho các file trang chính sạch sẽ, dễ đọc và dễ bảo trì.

### 7. Khi nào nên dùng Function, khi nào nên dùng Class và Object trong PHP
* **Dùng Function:** Khi thực hiện các tác vụ độc lập, xử lý dữ liệu đơn lẻ hoặc hàm tiện ích dùng chung (như định dạng chuỗi, định dạng tiền tệ, tính toán nhỏ) mà không cần gắn liền với trạng thái của một đối tượng.
* **Dùng Class và Object:** Khi mô hình hóa các thực thể có nhiều thuộc tính và hành vi đi kèm (như `Student`, `Product`, `Order`), cần quản lý dữ liệu theo từng đối tượng cụ thể và dễ mở rộng theo hướng đối tượng.

### 8. Ý nghĩa của từ khóa `$this` trong lớp
* `$this` đại diện cho **đối tượng hiện tại** đang gọi phương thức hoặc đang được thao tác.
* Giúp truy cập thuộc tính (`$this->fullName`) hoặc gọi phương thức khác (`$this->getAverage()`) thuộc về chính đối tượng đó.

### 9. Ý nghĩa của toán tử mũi tên (`->`)
* Dùng để **truy cập thuộc tính** hoặc **gọi phương thức** của một đối tượng (ví dụ `$sv->showInfo()`, `$this->scoreHtml`).

### 10. Lợi ích của việc tái sử dụng phương thức (Method Reuse) trong OOP
* Tránh viết lặp lại cùng một logic ở nhiều nơi (ví dụ `getRank()` gọi lại `getAverage()`, `showInfo()` gọi `getAge()`, `getTotalScore()`, `getRank()`, `getScholarship()`).
* Khi cần sửa công thức hoặc quy tắc (ví dụ đổi cách tính điểm trung bình), chỉ cần sửa tại một phương thức duy nhất, giảm sai sót và dễ bảo trì.

### 11. Phân biệt cách thức truyền dữ liệu của GET và POST
* **GET:** Gửi dữ liệu nối trực tiếp vào đường dẫn URL dưới dạng cặp `key=value` sau dấu `?` (nhận qua `$_GET` trong PHP); độ dài bị giới hạn theo URL và dễ thấy trên thanh địa chỉ.
* **POST:** Gửi dữ liệu tách biệt bên trong phần thân yêu cầu HTTP gửi tới server (nhận qua `$_POST` trong PHP); không gắn tham số lên URL và hỗ trợ dữ liệu lớn hoặc nhị phân (như file upload).

### 12. Vị trí dữ liệu được truyền
* **GET:** Truyền qua **URL (Query String)**.
* **POST:** Truyền qua **Request Body** (xem được trong tab **Payload** của DevTools).

### 13. Các trường hợp nên sử dụng GET và POST
* **Nên dùng GET:** Tìm kiếm, lọc dữ liệu, phân trang, xem chi tiết hoặc chia sẻ/bookmark đường dẫn chứa tham số (không chứa thông tin nhạy cảm).
* **Nên dùng POST:** Gửi form đăng nhập/đăng ký, thêm/sửa/xóa dữ liệu, gửi thông tin nhạy cảm (mật khẩu, dữ liệu cá nhân) hoặc tải tệp lên.