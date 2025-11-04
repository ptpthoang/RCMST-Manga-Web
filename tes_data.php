<?php
// Thực thi một file python và lấy kết quả
$command = "/test_data.py";
$output = shell_exec($command);
// In ra kết quả
echo $output;
?>