<?php
// Khai báo các biến để kết nối
$servername = "localhost"; // Tên máy chủ
$username = "root"; // Tên người dùng
$password = ""; // Mật khẩu
$database = "manga"; // Tên cơ sở dữ liệu

// Tạo kết nối
$conn = mysqli_connect($servername, $username, $password, $database);

// Kiểm tra kết nối
if (!$conn) {
  die("Kết nối thất bại: " . mysqli_connect_error());
}
echo "Kết nối thành công";
?>