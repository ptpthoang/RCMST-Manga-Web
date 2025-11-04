<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "manga";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$login = $_SESSION['username'] ;

//$sql = "UPDATE lichsu SET trinh_tham=trinh_tham+1 WHERE user=0";
$sql = "UPDATE lichsu
SET phieu_luu = IF(phieu_luu is null,1,phieu_luu+1)
WHERE user = '$login'";

if ($conn->query($sql) === TRUE) {
  //echo "Record updated successfully";
} else {
 // echo "Error updating record: " . $conn->error;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Wibu Jack</title>
  <link rel="icon" href="/image/images.png" />
  <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="/doc/sakura/style.css">


</head>

<body>
  <header>
  

    <a href="#" class="logo"><i class="fas fa-infinity"></i> Hoàng Hải Manga.</a>
    <nav class="navbar">
      <a href="/user.php">Trang chủ</a>
      <a href="#anime">List Truyện</a>
      <a href="#action">Thể loại</a>
      <a href="#child">Tìm kiếm</a>
      <?php
      $login = $_SESSION['username'];
      echo "<a style='background-color:green; margin-left:10px '>Hi, $login </a>" ?>
      
    </nav>
    <div class="icons">
      <i class="fas fa-bars" id="menu-bars"></i>
      <i class="fas fa-search" id="search-icon"></i>
      <i class="fa fa-user" aria-hidden="true"></i>
      <a href="/index.php"><i class="fa-sharp fa-solid fa-right-from-bracket"></i></a>
    </div>
    
  </header>
  
  <div class="thongtin">
    <div class="tieude">
      <span style="color: white; font-weight: bold; padding-left: 4px">Thông tin truyện</span>
    </div>
    <div class="gioithieu">
      <?php
      // Kết nối với cơ sở dữ liệu MySQL
      $servername = "localhost";
      $username = "root";
      $password = "";
      $dbname = "manga";

      // Tạo kết nối
      $conn = new mysqli($servername, $username, $password, $dbname);

      // Kiểm tra kết nối
      if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
      }

      $id = 15;
      $sql = "SELECT * FROM truyen WHERE id_tr = $id";
      $result = $conn->query($sql);
      $row = $result->fetch_assoc();
      $ten = $row["ten"];
      $tl = $row["theloai"];
      $tg = $row["tacgia"];
      $gt = $row["gioithieu"];
      $luotxem = $row["view"];
      $view = number_format($luotxem, 0, ",", ".");
      echo "<br><p class='tentruyen'>$ten</p>";
      echo "<p>Thể loại: <span>$tl<span></p>";
      echo "<p>Tác giả: <a>$tg</a></p>";
      echo "<p>Tình trạng: <span>Đang tiến hành</span></p>";
      echo "<p>Lượt xem: <a>$view</a></p>";
      echo "<p>Nội dung:<br><br><a>$gt</a></p>";
      $conn->close();
      ?>
      <div class="tieude">
        <span style="color: white; font-weight: bold; padding-left: 4px">Danh sách chương</span>
      </div>
      <div class="sochap">
        <!-- <br>
        <a class="btn3" href="">Chương 1019</a><br><br>
        <a href="">Chương 1018</a><br><br>
        <a href="">Chương 1017</a><br><br>
        <a href="">Chương 1016</a><br><br>
        <a href="">Chương 1015</a><br><br>
        <a href="">Chương 1014</a><br><br>
        <a href="">Chương 1013</a><br><br>
        <a href="">Chương 1012</a> -->
        <table>
          <tbody>
            <tr>
              <td>Chương 102</td>
              <td>vài giờ trước</td>

            </tr>
            <tr>
              <td>Chương 101</td>
              <td>1 ngày trước</td>

            </tr>
            <tr>
              <td>Chương 109</td>
              <td>7 ngày trước</td>

            </tr>
            <tr>
              <td>Chương 108</td>
              <td>1 tuần trước</td>

            </tr>
            <tr>
              <td>Chương 107</td>
              <td>2 tuần trước</td>
            </tr>

            <tr>
              <td>Chương 106</td>
              <td>3 tuần trước</td>
            </tr>
            


          </tbody>

        </table>
        <a style="font-style: italic; margin-left:120px" href=""><i class="fa-fa-plus"></i> xem thêm</a>
        <br>
        <br>
      </div>
      <div class="tieude">
        <span style="color: white; font-weight: bold; padding-left: 4px">Gợi ý cho bạn</span>
      </div>
      <div class="rcm">
        <?php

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
          while ($row = $result->fetch_assoc()) {
            $data[$row["user"]] = array(
              "Trinh thám" => $row["trinh_tham"],
              "Hành động" => $row["hanh_dong"],
              "Phiêu lưu" => $row["phieu_luu"],
              "Hài hước" => $row["hai_huoc"]
            );
          }
        }

        // Đóng kết nối
        $conn->close();

        // Tạo một ma trận đặc trưng cho các sản phẩm
        $products = array("Trinh thám", "Hành động", "Phiêu lưu", "Hài hước");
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
        function cosine_similarity($a, $b)
        {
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
        usort($similarities, function ($a, $b) {
          return -1 * ($a["similarity"] - $b["similarity"]);
        });

        // Chọn ra những sản phẩm có độ tương đồng cao nhất để gợi ý cho người dùng
        $recommendations = array();
        foreach ($similarities as $item) {
          // Nếu người dùng chưa tiếp cận sản phẩm này hoặc đã tiếp cận nhưng ít hơn số lần tiếp cận tối đa 
          if (
            !isset($data[$current_user][$item["product"]]) ||
            (isset($data[$current_user][$item["product"]]) &&
              !is_null($data[$current_user][$item["product"]]) &&
              intval($data[$current_user][$item["product"]]) < 10)
          ) {
            // Thêm vào biến recommendations
            array_push($recommendations, array(
              "product" => $item["product"],
              "similarity" => round($item["similarity"], 2)
            ));
          }
        }
        //         $best_recommendation = $recommendations[0];
        //         $rdtl = $best_recommendation['product'];
        //         $sql2= "SELECT * FROM truyen
        // WHERE theloai = $rdtl
        // ORDER BY RAND()
        // LIMIT 2";
        //         $result2 = $conn->query($sql2);
        //         // Hiển thị dữ liệu trong bảng HTML
        //         echo "<table border='1'>";
        //         echo "<tr><th>Tên truyện</th><th>Thể loại</th></tr>";
        //         if ($result2->num_rows > 0) {
        //           // Lặp qua từng dòng kết quả
        //           while ($row = $result2->fetch_assoc()) {
        //             echo "<tr><td>" . $row["ten"] . "</td><td>" . $row["theloai"] . "</td></tr>";
        //           }
        //         } else {
        //           echo "Không có kết quả";
        //         }
        //         echo "</table>";
        //         // Đóng kết nối
        //         $conn->close();
        ?>
        
<div class="test">
  <br>
<?php
        // Tạo kết nối với cơ sở dữ liệu
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "manga";
        // Create connection
        $conn = new mysqli($servername, $username, $password, $dbname);
        // Check connection
        if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
        }
        // Kiểm tra kết nối
        if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
        }
        // Truy vấn dữ liệu
        $best_recommendation = $recommendations[0];
        $rdtl = $best_recommendation['product'];
        $sql = "SELECT * FROM truyen WHERE theloai = '$rdtl' ORDER BY RAND() LIMIT 2";
        $result2 = $conn->query($sql);
        // Hiển thị dữ liệu trong bảng HTML
        echo "<table border='1'>";
        // echo "<tr><th>Bìa<th><th>Tên truyện</th><th>Thể loại</th></tr>";
        if ($result2->num_rows > 0) {
          // Lặp qua từng dòng kết quả
          while ($row = $result2->fetch_assoc()) {
             echo "<tr><td><img style='width:80px; height: 50px; margin-bottom:10px' src='/image/". $row["img"]. "'></td><td>" . $row["ten"] . "</td><td>" . $row["theloai"] . "</td> </tr>";
           
          }
        } else {
          echo "Không có kết quả";
        }
        echo "</table>";
        // Đóng kết nối
        $conn->close();
        ?>
</div>

      </div>
    </div>
<br>
<br>

  </div>


  <div class="anhbia">
    <img class="img-re" src="/image/chapter/Blue_Lock_vol_1.jpg" alt="">
    <div class="nut" style="padding-left:30px; padding-top:13px">
      <a href="/doc/conan/chap1019/conan1019.php" class="btn2">Đọc ngay</a>
    </div>

  </div>


  <!-- <div class="copyright container">
    <a style="color: aliceblue;" href="#" class="logo"><i style="color: red;" class="fas fa-infinity"></i> Hoàng Hải Manga.</a>
    <p>&#169;Bản quyền thuộc về tôi</p>
  </div> -->
  <script>
    window.onscroll = function() {
      myFunction()
    };

    var navbar = document.getElementById("navbarchap");
    var sticky = navbar.offsetTop;

    function myFunction() {
      if (window.pageYOffset >= sticky) {
        navbar.classList.add("sticky")
      } else {
        navbar.classList.remove("sticky");
      }
    }
  </script>


  <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

  <script src="main.js"></script>

</body>

</html>