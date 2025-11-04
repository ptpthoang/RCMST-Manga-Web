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
SET trinh_tham = IF(trinh_tham is null,1,trinh_tham+1)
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
    <link rel="icon" href="/image/images.png"/>
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="/doc/conan/style.css">
    <style>

#navbarchap {
    /* display: inline; */
  overflow: hidden;
  background-color: #333;
}

#navbarchap a {
  float: left;
  display: block;
  color: #f2f2f2;
  text-align: center;
  padding: 14px 16px;
  text-decoration: none;
  font-size: 17px;
}

#navbarchap a:hover {
  background-color: #ddd;
  color: black;
}

#navbarchap a.active {
  background-color: #04AA6D;
  color: white;
}

.content {
  padding: 16px;
}

.sticky {
  position: fixed;
  top: 0;
  width: 100%;
}

.sticky + .content {
  padding-top: 60px;
}



body .iconchap i:hover{
    color: var(--red);
    background: #fff;
    transform: rotate(360deg);
}

    
body .iconchap i, body .iconchap a {
    cursor: pointer;
    margin-left: .5rem;
    height: 4rem;
    line-height: 4rem;
    width: 4rem;
    text-align: center;
    font-size: 1.7rem;
    color: #fff;
    border-radius: 50%;
    background: var(--red);
}
.goiy p, .goiy a{
    display: inline;
}
.next i, .next p{
    display: inline;
}
.btn1{
  /* margin-top:1rem; */
    display: inline-block;
    font-size: 1.5rem;
    color: #fff;
    background: red;
    border-radius: .5rem;
    cursor: pointer;
     padding: .2rem 2rem; 
}

</style>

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
             $login = $_SESSION['username'] ;
             echo "<a> $login </a>"?>
             
        </nav>
        <div class="icons">
            <i class="fas fa-bars" id="menu-bars"></i>
            <i class="fas fa-search" id="search-icon"></i>
            <i class="fa fa-user" aria-hidden="true"></i>
            <a href="/index.php"><i class="fa-sharp fa-solid fa-right-from-bracket"></i></a>
        </div>
    </header>
    <!-- <div class="content">
        <a>Thám tử lừng danh Conan</a>
    
    </div> -->
    <div id="navbarchap">
        <div class="nametruyen">
            <a>Thám tử lừng danh Conan - Chap 1019</a>
        </div>

        <div style="padding-left: 47%; padding-top: 0.5rem" class="iconchap">
            <span title="Yêu thích"><i class="fa-sharp fa-solid fa-heart"></i></span>
            <i class="fa-sharp fa-solid fa-heart-crack"></i>
            <!-- <i class="fa-sharp fa-solid fa-right"></i> -->
           
           
        </div>

            
        
</div>

    <div class="truyen">

        <div style="text-align: center; padding-top: 5rem;"class="page-chapter">
            <img alt="Thám Tử Conan chap 1109" src="/manga/conan/chap 1019/trang1.jpg">
        </div>
        <div style="text-align: center; padding: 0px;"class="page-chapter">
            <img alt="Thám Tử Conan chap 1109" src="/manga/conan/chap 1019/trang2.jpg">
        </div>
        <div style="text-align: center; padding: 0px;"class="page-chapter">
            <img alt="Thám Tử Conan chap 1109" src="/manga/conan/chap 1019/trang3.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/trang4.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/005-35e8479.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/006-ec9850f.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/007-fbb2d3a.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/008-4edc316.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/009-eecd4d7.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/010-d10b0c1.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/011-13af449.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/012-c0d8a7d.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/013-4b365b0.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/014-dce67c6.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/015-936b3f1.jpg">
        </div>
        <div style="text-align: center; padding: 0px;" class="page-chapter">
            <img alt="Thám Tử Conan chap 1109 - Trang 1" src="/manga/conan/chap 1019/016-11e7e27.jpg">
        </div>

    </div>
    <div style="text-align: center; padding-top: 30px ; color:#f9e900; font-size:30px" class="next">
        
        
        <a style="color: #f9e900;" href="#"><i class="fa fa-chevron-left" aria-hidden="true"></i></a>
        <p style="padding: 50px; font-size: 25px">Đọc tiếp</p>
        <a style="color: #f9e900;" href="#"><i class="fa fa-chevron-right" aria-hidden="true"></i></a>


    </div>

    <div style="text-align: center; padding-top:40px" class="goiy">
    <h2 style="color: red; font-size: 40px;padding-bottom:20px">Gợi ý cho bạn</h2>
    <div style="background-color: #ddd; height: 30px" class="dong1">

    
        
        <p style="font-size: 22px; padding-right: 40px; color: #800080; font-weight: bold;">Shin cậu bé bút chì</p>
        <a href="#" class="btn1">Đọc truyện</a> 
</div>
<div style="background-color: #ddd; height: 35px" class="dong2">

    
        
        <p style="font-size: 22px; padding-right: 40px; color:#800080; font-weight: bold;">Thủy thủ mặt trăng</p>
        <a href="#"class="btn1">Đọc truyện</a> 
</div>

    </div>


<div class="copyright container">
    <a style="color: aliceblue;" href="#" class="logo"><i style="color: red;" class="fas fa-infinity"></i> Hoàng Hải Manga.</a>
    <p>&#169;Bản quyền thuộc về tôi</p>
</div>
<script>
window.onscroll = function() {myFunction()};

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
