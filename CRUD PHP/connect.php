<?php
$dbhost = "localhost";
$dbuser = "root";
$dbpass = "root";
$dbname = "book_crud";

$conn = mysqli_connect($dbhost, $dbuser, $dbpass, $dbname);
if(!$conn) {
    die("Something went wrong");
}
?>