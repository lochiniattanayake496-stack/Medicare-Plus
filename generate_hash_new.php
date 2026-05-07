<?php
// The new standard password
$password = "password123"; 

// This function creates the secure hash
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

echo "<h2>New Password Hashing Tool</h2>";
echo "The password to use for login is: <strong>" . $password . "</strong><br>";
echo "The new HASHED value to paste into the database is:<br>";
echo "<textarea rows='3' cols='60' style='width: 100%;'>**" . $hashed_password . "**</textarea>";
?>