<?php 
// db_connect.php - mysqli connection used by other files

$server = "localhost";
$user = "root";
$password = "";
$dbase= "medicare_plus";

$conn = mysqli_connect($server, $user, $password, $dbase );

if(!$conn) {

	die("Connection failed: ".mysqli_connect_error());

}
