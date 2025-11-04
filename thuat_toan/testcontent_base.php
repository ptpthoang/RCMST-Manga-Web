<?php
session_start();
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

// Tạo một ma trận đặc trưng cho các sản phẩm
$products = array("trinhtham", "hanhdong", "phieuluu", "haihuoc");
$features = array();
foreach ($products as $product) {
  // Tạo một vector đặc trưng cho mỗi sản phẩm
  // Giá trị 1 nếu sản phẩm có đặc trưng đó, 0 nếu không
  $vector = array();
  foreach ($products as $feature) {
    if ($product == $feature) {
      array_push($vector, 1);
    } else {
      array_push($vector, 0);
    }
  }
  // Thêm vector vào ma trận
  array_push($features, $vector);
}

// Tạo một vector đặc trưng cho người dùng hiện tại
$current_user = $_SESSION['username'];
$user_vector = array();
foreach ($products as $feature) {
  // Tính toán giá trị trung bình của đặc trưng trong các sản phẩm đã tiếp cận
  // Bỏ qua giá trị null
  $sum = 0;
  $count = 0;
  foreach ($data as $user => $items) {
    if ($user == $current_user && isset($items[$feature]) && $items[$feature] != null) {
      $sum += $items[$feature];
      $count++;
    }
  }
  // Nếu không có giá trị nào, gán giá trị là 0
  // Ngược lại, gán giá trị là tổng chia cho số lượng
  if ($count == 0) {
    array_push($user_vector, 0);
  } else {
    array_push($user_vector, $sum / $count);
  }
}

// Tạo một hàm để tính toán cosine similarity giữa hai vector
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

// Tính toán độ tương đồng giữa vector đặc trưng của người dùng và ma trận đặc trưng của các sản phẩm
$similarities = array();
foreach ($features as $index => $product_vector) {
   // Tính cosine similarity giữa user_vector và product_vector
   // Lưu vào mảng similarities với key là tên sản phẩm
   array_push($similarities, array(
     "product" => $products[$index],
     "similarity" => cosine_similarity($user_vector, $product_vector)
   ));
}

// Sắp xếp các sản phẩm theo thứ tự giảm dần của độ tương đồng
usort($similarities, function($a, $b) {
   return -1 * ($a["similarity"] - $b["similarity"]);
});

// Chọn ra những sản phẩm có độ tương đồng cao nhất để gợi ý cho người dùng
$recommendations = array();
foreach ($similarities as $item) {
   // Nếu người dùng chưa tiếp cận sản phẩm này hoặc đã tiếp cận nhưng ít hơn số lần tiếp cận tối đa (ví dụ: <5)
   if (!isset($data[$current_user][$item["product"]]) || 
       (isset($data[$current_user][$item["product"]]) && 
        !is_null($data[$current_user][$item["product"]]) && 
        intval($data[$current_user][$item["product"]]) <5)) 
   {
     // Thêm vào biến recommendations
     array_push($recommendations, array(
       "product" => $item["product"],
       "similarity" => round($item["similarity"],2)
     ));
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
<h1>Sản phẩm được gợi ý cho bạn là:</h1>
<?php 
// Lấy ra sản phẩm có độ tương đồng cao nhất trong biến recommendations
// Nếu biến recommendations không rỗng
if (count($recommendations) > 0) {
   // Lấy ra phần tử đầu tiên của biến recommendations
   $best_recommendation = $recommendations[0];
   // In ra tên sản phẩm và giá trị độ tương đồng
   echo "<p>".$best_recommendation["product"]." (".$best_recommendation["similarity"].")</p>";
} else {
   // Nếu biến recommendations rỗng, in ra thông báo không có sản phẩm nào được gợi ý
   echo "<p>Không có sản phẩm nào được gợi ý cho bạn.</p>";
}
?>
</body>
</html>
