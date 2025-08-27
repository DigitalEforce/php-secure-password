<?php
require 'SecurePassword.php';

// Define your secret key (keep this safe!)
$encryptionKey = "mySuperSecretKey123";

// Create an instance
$secure = new SecurePassword($encryptionKey);

// Encrypt a password
$password = "MyPassword@123";
$encrypted = $secure->encrypt($password);

echo "Encrypted: " . $encrypted . PHP_EOL;

// Decrypt it back
$decrypted = $secure->decrypt($encrypted);

echo "Decrypted: " . $decrypted . PHP_EOL;
?>
