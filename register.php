<?php
// Khởi tạo biến lưu trữ thông báo lỗi
$error = "";

// Kiểm tra nếu người dùng đã nhấn nút đăng ký
if (isset($_POST['submit'])) {
  // Lấy dữ liệu từ form
  $username = $_POST['username'];
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];
  $email = $_POST['email'];

  // Kiểm tra dữ liệu có hợp lệ không
  if (empty($username) || empty($password) || empty($confirm_password) || empty($email)) {
    // Nếu có trường nào bỏ trống thì hiển thị thông báo lỗi
    $error = "Vui lòng nhập đầy đủ thông tin.";
  } else if ($password != $confirm_password) {
    // Nếu mật khẩu và xác nhận mật khẩu không khớp thì hiển thị thông báo lỗi
    $error = "Mật khẩu và xác nhận mật khẩu không khớp.";
  } else {
    // Nếu dữ liệu hợp lệ thì kết nối với cơ sở dữ liệu
    $conn = mysqli_connect("localhost", "root", "", "manga");
    if (!$conn) {
      // Nếu kết nối thất bại thì hiển thị thông báo lỗi
      die("Kết nối cơ sở dữ liệu thất bại: " . mysqli_connect_error());
    }

    // Tạo câu truy vấn kiểm tra tên đăng nhập hoặc email đã tồn tại chưa
    $sql = "SELECT * FROM account WHERE username = '$username' OR email = '$email'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
      // Nếu có kết quả trả về thì hiển thị thông báo lỗi
      $error = "Tên đăng nhập hoặc email đã tồn tại.";
    } else {
      // Nếu không có kết quả trả về thì tạo câu truy vấn thêm người dùng mới vào bảng users
      $sql = "INSERT INTO lichsu (user) VALUES ('$username');INSERT INTO account (username, password, email) VALUES ('$username', '$password', '$email')";
      if (mysqli_multi_query($conn, $sql)) {
        // Nếu truy vấn thành công thì hiển thị thông báo thành công
        echo "Đăng ký thành công. Bạn có thể <a href='login.php'>đăng nhập</a> ngay bây giờ.";
        
      } else {
        // Nếu truy vấn thất bại thì hiển thị thông báo lỗi
        echo "Đăng ký thất bại. Lỗi: " . mysqli_error($conn);
      }
    }

    // Đóng kết nối cơ sở dữ liệu
    mysqli_close($conn);
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wibu Jack</title>
    <link rel="icon" href="/image/images.png"/>
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="/css/login.css">

</head>
<body>
<header>
        <a href="#" class="logo"><i class="fas fa-infinity"></i> Hoàng Hải Manga.</a>
        <nav class="navbar">
             <a href="index.html">Trang chủ</a>
             <a href="#anime">List Truyện</a>
             <a href="#action">Thể loại</a>
             <a href="#child">Tìm kiếm</a>
             <a href="#child">Đăng nhập</a>
            
        </nav>
        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
            <i class="fas fa-search" id="search-icon"></i>
            <a href="#" class="fas fa-heart"></a>
        </div>
    </header>

    <div style="text-align: center; padding-top: 100px; padding-bottom: 200px" class="formdk">
    <body>
  <h1 style="color: red; padding-bottom: 50px; font-size: 50px ">Đăng ký</h1>
  <!-- Hiển thị thông báo lỗi nếu có -->
  <?php if ($error != "") { ?>
    <p style="color: red;"><?php echo $error; ?></p>
  <?php } ?>
  <!-- Tạo form đăng ký với phương thức POST -->
  <form style="color: red;" action="register.php" method="POST">
    <label style="padding-right: 10px; font-size: 15px" for="username">Tài khoản:</label>
    <input  type="text" id="username" name="username">
    <br>
    <br>
    <label style="padding-right: 10px; font-size: 15px" for="password">Mật khẩu:</label>
    <input type="password" id="password" name="password">
    <br>
    <br>
    <label style="padding-right: 10px; font-size: 15px" for="confirm_password">Xác nhận:</label>
    <input type="password" id="confirm_password" name="confirm_password">
    <br>
    <br>
    <label style="padding-right: 33px; font-size: 15px" for="email">Email:</label>
<input  type="email" id="email" name="email">
<br>
<br>
<br>
<input style="width: 70px; height: 25px;" type="submit" name="submit" value="Đăng ký">
</form>
</body>
  </div>

  <div class="copyright container">
    <a style="color: aliceblue;" href="#" class="logo"><i style="color: red;" class="fas fa-infinity"></i> Hoàng Hải Manga.</a>
    <p>&#169;Bản quyền thuộc về tôi</p>
</div>
</body>
</html>
