<?php
require 'db.php';

$username = 'admin';
$password = '12345';
// Generate a fresh hash for '12345'
$new_hash = password_hash($password, PASSWORD_DEFAULT);

// Update the database
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $new_hash, $username);

if ($stmt->execute()) {
    echo "Password updated successfully for 'admin'! <br>";
    echo "Hash used: " . $new_hash;
} else {
    echo "Error updating password: " . $conn->error;
}
?>