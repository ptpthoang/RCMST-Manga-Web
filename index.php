<?php

if(isset($_GET['id_tr'])) $id=$_GET['id_tr']; else $id=0;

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

$sql = "SELECT * FROM truyen WHERE id_tr =" .$id;
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  // output data of each row
  $kq="";
  while($row = $result->fetch_assoc()) {
    $kq.= '<h3>'.$row["ten"].'<h3>
    <p style="text-align: justify;">'.$row["gioithieu"].'</p>
    <p style= "font-size: 1.8rem; color: #FF0000; padding-top: 5px">Chap: '.$row["chap"].'<p>';
  }
} else {
  echo "0 results";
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
    <link rel="icon" href="image/images.png" />
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="style.css">

</head>

<body>


    <header>
        <a href="#" class="logo"><i class="fas fa-infinity"></i> Hoàng Hải Manga.</a>
        <nav class="navbar">
            <a href="index.html">Trang chủ</a>
            <a href="#anime">List Truyện</a>
            <a href="#action">Thể loại</a>
            <a href="#child">Tìm kiếm</a>
            <a href="/login.php">Đăng nhập</a>
        </nav>
        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
            <i class="fas fa-search" id="search-icon"></i>
            <a href="#" class="fas fa-heart"></a>
        </div>
    </header>

    <section class="home" id="home">

        <div class="swiper home-slider">

            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="box " style="background: url(image/conan3.png) no-repeat;">
                        <div class="content">
                            <h3>Thám tử lừng danh conan</h3>
                            <p>Bộ truyện tranh Nhật Bản của tác giả Gosho Aoyama<br>
                                kể về Kudo Shinichi - một thám tử trung học nổi tiếng bị biến thành cậu bé Conan sau khi uống loại thuốc teo nhỏ của Tổ chức Áo Đen. Cậu bé tiếp tục điều tra và phá những vụ án hóc búa bên cạnh thám tử Mori Kogoro và tìm cách trở lại thân hình ban đầu.</p>
                            <a href="/doc/conan/chap1019/conan1019.php" class="btn">Đọc truyện</a>
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box second" style="background: url(image/doraemons9_07_horizontalposter-6c4d708980d3-1609395243354-9fo2xUfP.png) no-repeat;">
                        <div style="padding-left: 13rem; padding-bottom: 17rem;" class="content">
                            <!-- <h3>Doraemon</h3>
                         <p> Bộ truyện tranh Nhật Bản của tác giả Yoshito Usui kể về cuộc sống hài hước và tinh nghịch của cậu bé Shin 5 tuổi và gia đình, bạn bè của cậu.</p>
                        <a href="#" class="btn">Đọc truyện</a> -->
                        </div>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box " style="background: url(image/spy4.jpg) no-repeat;">
                        <div style="padding-left: 45rem;" class="content">
                            <h3></h3>
                            <p><br><br><br><br><br></p>

                        </div>
                        <!-- <a style="padding-top: 5rem" href="#" class="btn">Đọc truyện</a> -->
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box " style="background: url(image/tokyorvg.jpg) no-repeat;">
                        <div style="padding-left: 45rem;" class="content">
                            <h3></h3>
                            <p><br><br><br><br><br></p>

                        </div>
                        <!-- <a style="padding-top: 5rem" href="#" class="btn">Đọc truyện</a> -->
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box " style="background: url(image/dbzk_game-thumbnail.jpg) no-repeat;">
                        <div style="padding-right: 20rem; padding-top: 18rem;" class="content">
                            <h3>dragonball</h3>
                            <p>Bộ truyện tranh Nhật Bản của tác giả Akira Toriyama kể về cuộc phiêu lưu của cậu bé Son Goku</p>
                            <a href="#" class="btn">Đọc truyện</a>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <section class="anime" id="anime">
        <h1 class="heading">Mới cập nhật</h1>
        <div class="swiper anime-slider">

            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/ranking.jpg) no-repeat;"></div>
                    <div class="content">
                        <?php
                        echo $kq
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(/image/mobpsy.png) no-repeat;"></div>
                    <div class="content">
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

                        // Truy vấn dữ liệu từ bảng sản phẩm với id cho trước
                        $id = 17; // Giả sử bạn muốn lấy sản phẩm có id là 1
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/romantic.jpg) no-repeat;"></div>
                    <div class="content">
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

                        // Truy vấn dữ liệu từ bảng sản phẩm với id cho trước
                        $id = 16; // Giả sử bạn muốn lấy sản phẩm có id là 1
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/Blue-Lock-Project-World.jpg) no-repeat;"></div>
                    <div class="content">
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
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/conan-1-6623.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 4;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/death-note-yagami-light-anime-manga.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 5;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/fullmetal-alchemist-4-1667451879-32.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 6;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/Urusei-Yatsura-Season-2-release-date-Lum-the-Invader-Girl-Season-2-All-Stars-in-2023.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 18;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/attack-on-titan-2-1.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 8;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/tokyo-revenger-1-1425.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 9;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/vua-tro-choi-yugi-oh-tap-1.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 10;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/sakura.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 11;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $chap = $row["chap"];
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: #FF0000; padding-top: 5px'>Chap: $chap<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>


            </div>
        </div>
    </section>
    <section class="action" id="action">
        <h1 class="heading">Nhiều lượt xem nhất</h1>
        <div class="swiper action-slider">
            <div class="swiper-wrapper">



                <div class="swiper-slide">
                    <div class="box" style="background: url(image/top-phim-doraemon-hay-nhat.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 12;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $view = $row["view"];
                        $view1 = number_format($view, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: yellow; padding-top: 5px'>View: $view1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/fbsscover.png) no-repeat;"></div>
                    <div class="content">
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

                        $id = 13;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $view = $row["view"];
                        $view1 = number_format($view, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: yellow; padding-top: 5px'>View: $view1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/conan-1-6623.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 4;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $view = $row["view"];
                        $view1 = number_format($view, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: yellow; padding-top: 5px'>View: $view1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/attack-on-titan-2-1.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 8;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $view = $row["view"];
                        $view1 = number_format($view, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: yellow; padding-top: 5px'>View: $view1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/Kimetsu-no-Yaiba-Mobile-4.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 1;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $view = $row["view"];
                        $view1 = number_format($view, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: yellow; padding-top: 5px'>View: $view1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/nả.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 2;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $view = $row["view"];
                        $view1 = number_format($view, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: yellow; padding-top: 5px'>View: $view1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/spy-x-family-crunchyroll-anime-fecha.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 7;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $view = $row["view"];
                        $view1 = number_format($view, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: yellow; padding-top: 5px'>View: $view1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/gia-dinh-shin-cau-be-but-chi.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 3;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $view = $row["view"];
                        $view1 = number_format($view, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: yellow; padding-top: 5px'>View: $view1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>



            </div>
        </div>
    </section>

    <section class="child" id="child">
        <h1 class="heading">Được ưa thích nhiều nhất</h1>
        <div class="swiper child-slider">
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/attack-on-titan-2-1.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 8;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $like = $row["tonglike"];
                        $like1 = number_format($like, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: pink; padding-top: 5px'>Like: $like1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/dragonball1.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 13;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $like = $row["tonglike"];
                        $like1 = number_format($like, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: pink; padding-top: 5px'>Like: $like1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/cyber1.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 19;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $like = $row["tonglike"];
                        $like1 = number_format($like, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: pink; padding-top: 5px'>Like: $like1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/lupin.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 20;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $like = $row["tonglike"];
                        $like1 = number_format($like, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: pink; padding-top: 5px'>Like: $like1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/spy-x-family-crunchyroll-anime-fecha.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 7;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $like = $row["tonglike"];
                        $like1 = number_format($like, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: pink; padding-top: 5px'>Like: $like1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/doraemon.png) no-repeat;"></div>
                    <div class="content">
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

                        $id = 12;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $like = $row["tonglike"];
                        $like1 = number_format($like, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: pink; padding-top: 5px'>Like: $like1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

                <div class="swiper-slide">
                    <div class="box" style="background: url(image/jormungand.jpg) no-repeat;"></div>
                    <div class="content">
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

                        $id = 21;
                        $sql = "SELECT * FROM truyen WHERE id_tr = $id";
                        $result = $conn->query($sql);
                        $row = $result->fetch_assoc();
                        $ten = $row["ten"];
                        $gt = $row["gioithieu"];
                        $like = $row["tonglike"];
                        $like1 = number_format($like, 0, ",", ".");
                        echo "<h3>$ten<h3>";
                        echo "<p style='text-align: justify;'>$gt</p>";
                        echo "<p style= 'font-size: 1.8rem; color: pink; padding-top: 5px'>Like: $like1<p>";
                        $conn->close();
                        ?>
                        <a href="#" class="btn">Đọc truyện</a>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="family" id="family">
        <h1 class="heading">Gợi ý cho bạn</h1>
        <div class="swiper family-slider">
            <div class="swiper-wrapper">

            </div>
        </div>
    </section>


    <div class="copyright container">
        <a style="color: aliceblue;" href="#" class="logo"><i style="color: red;" class="fas fa-infinity"></i> Hoàng Hải Manga.</a>
        <p>&#169;Bản quyền thuộc về tôi</p>
    </div>


    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>

    <script src="main.js"></script>
    <script>
        window.onscroll = function() {
            myFunction()
        };

        var navbar = document.getElementById("navbar");
        var sticky = navbar.offsetTop;

        function myFunction() {
            if (window.pageYOffset >= sticky) {
                navbar.classList.add("sticky")
            } else {
                navbar.classList.remove("sticky");
            }
        }
    </script>
</body>

</html>