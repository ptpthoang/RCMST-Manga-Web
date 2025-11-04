<?php
// Tạo kết nối với database managa
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "manga";

$conn = new mysqli($servername, $username, $password, $dbname);

// Kiểm tra kết nối
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Lấy dữ liệu từ bảng truyen
$sql = "SELECT * FROM truyen";
$result = $conn->query($sql);

// In ra dưới dạng mảng html
if ($result->num_rows > 0) {
  echo "<table>";
  echo "<tr><th>Tên truyện</th><th>Thể loại</th><th>Chap</th></tr>";
  while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>" . $row["ten"] . "</td>";
    echo "<td>" . $row["theloai"] . "</td>";
    echo "<td>" . $row["chap"] . "</td>";
    echo "</tr>";
  }
  echo "</table>";
} else {
  echo "Không có dữ liệu";
}

// Đóng kết nối
$conn->close();
// Thực thi một file python và lấy kết quả
$command = "/test_data.py";
$output = shell_exec($command);
// In ra kết quả
echo $output;
?>