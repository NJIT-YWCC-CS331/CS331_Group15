<?php
include 'db_connect.php';

$table_sql = "CREATE TABLE IF NOT EXISTS ADMIN (
    Admin_ID INT PRIMARY KEY AUTO_INCREMENT,
    Username VARCHAR(50) UNIQUE,
    Password VARCHAR(255)
)";

if ($conn->query($table_sql) === TRUE) {
    echo "Table 'ADMIN' check passed.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$new_username = "manager";
$new_password = "password123";

$hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

$insert_sql = "INSERT IGNORE INTO ADMIN (Username, Password) 
               VALUES ('$new_username', '$hashed_password')";

if ($conn->query($insert_sql) === TRUE) {
    if ($conn->affected_rows > 0) {
        echo "Success! New Admin created.<br>";
        echo "<strong>Username:</strong> $new_username<br>";
        echo "<strong>Password:</strong> $new_password<br>";
        echo "<br><a href='admin_login.php'>Go to Admin Login</a>";
    } else {
        echo "Admin '$new_username' already exists. <a href='admin_login.php'>Login here</a>";
    }
} else {
    echo "Error inserting admin: " . $conn->error;
}

$conn->close();
?>