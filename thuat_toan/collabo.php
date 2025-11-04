<?php
session_start();
// Đoạn mã code PHP để tính toán và lấy ra các sản phẩm được gợi ý
// Bạn có thể sao chép và dán đoạn mã code này từ phần trả lời trước đó
// Bạn cần thay đổi các thông tin kết nối với cơ sở dữ liệu MySQL và tên của bảng lịch sử cho phù hợp với website của bạn
// Kết nối với cơ sở dữ liệu MySQL
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "manga";
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
 die("Connection failed: " . $conn->connect_error);
}
// Truy vấn dữ liệu từ bảng lịch sử
$sql = "SELECT * FROM lichsu";
$result = $conn->query($sql);
// Tạo một mảng để lưu trữ dữ liệu
$data = array();
// Duyệt qua kết quả truy vấn và thêm vào mảng
if ($result->num_rows > 0) {
 while($row = $result->fetch_assoc()) {
 $data[$row["user"]] = array(
 "trinhtham" => $row["trinh_tham"],
 "hanhdong" => $row["hanh_dong"],
 "phieuluu" => $row["phieu_luu"],
 "haihuoc" => $row["hai_huoc"]
 );
 }
}
// Đóng kết nối
$conn->close();
// Tạo một hàm để tính toán cosine similarity giữa hai mảng
function cosine_similarity($a, $b) {
 // Tính tổng bình phương của các phần tử của a
 $sum_a = 0;
 foreach ($a as $value) {
 $sum_a += pow($value, 2);
 }
 // Tính tổng bình phương của các phần tử của b
 $sum_b = 0;
 foreach ($b as $value) {
 $sum_b += pow($value, 2);
 }
 // Tính tích vô hướng của a và b
 $dot_product = 0;
 foreach ($a as $key => $value) {
 if (isset($b[$key])) {
 $dot_product += $value * $b[$key];
 }
 }
 // Tính cosine similarity
 if ($sum_a == 0 || $sum_b == 0) {
 return 0;
 } else {
 return $dot_product / (sqrt($sum_a) * sqrt($sum_b));
 }
}
// Giả sử người dùng hiện tại là ptpthoang
$current_user = $_SESSION['username'];
// Tạo một biến để lưu trữ người dùng có độ tương đồng cao nhất và giá trị độ tương đồng
$best_match = array(
 "user" => "",
 "similarity" => -1
);
// Duyệt qua các người dùng khác trong mảng data
foreach ($data as $user => $items) {
 // Nếu không phải là người dùng hiện tại
 if ($user != $current_user) {
 // Tính độ tương đồng giữa người dùng hiện tại và người dùng khác
 $similarity = cosine_similarity($data[$current_user], $items);
 // Nếu độ tương đồng cao hơn giá trị hiện tại của biến best_match
 if ($similarity > $best_match["similarity"]) {
 // Cập nhật biến best_match
 $best_match["user"] = $user;
 $best_match["similarity"] = $similarity;
 }
 }
}
// Tạo một biến để lưu trữ các sản phẩm được gợi ý
$recommendations = array();
// Nếu có người dùng có độ tương đồng cao nhất
if ($best_match["user"] != "") {
 // Lấy ra các sản phẩm mà người dùng có độ tương đồng cao nhất đã tiếp cận nhưng người dùng hiện tại chưa tiếp cận
 foreach ($data[$best_match["user"]] as $product => $count) {
 if ($count > 0 && (!isset($data[$current_user][$product]) || $data[$current_user][$product] == null)) {
 // Thêm vào biến recommendations
 array_push($recommendations, $product);
 }
 }
}
// Đoạn mã code HTML để hiển thị kết quả gợi ý trên website
?>
<!DOCTYPE html>
<html>
<head>
<title>Gợi ý sản phẩm</title>
</head>
<body>
<h1>Các sản phẩm được gợi ý cho bạn là:</h1>
<ul>
<?php
// Duyệt qua biến recommendations và in ra từng sản phẩm được gợi ý
foreach ($recommendations as $product) {
 echo "<li>$product</li>";
}
?>
</ul>
</body>
</html>