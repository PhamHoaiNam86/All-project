<?php

$DB_HOST = 'http://localhost:8082/';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'project_nhom18'; //tên database
$port = 3309;

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME,$port) or die("Không thể kết nối tới cơ sở dữ liệu");
if ($conn) {
    mysqli_query($conn, "SET NAMES 'utf8'");
}
?>