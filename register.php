<?php
include 'db_connect.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $nationality = $_POST['nationality'] ?? '';
    $phone = $_POST['phone'] ?? '';

    if (!empty($fullname) && !empty($email) && !empty($password)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO PASSENGER (Full_Name, Email, Date_of_Birth, Nationality, Phone, Password) 
                VALUES ('$fullname', '$email', '$dob', '$nationality', '$phone', '$hashed_password')";

        if ($conn->query($sql) === TRUE) {
            $message = "<p style='color:green;'>Registration successful! <a href='login.php'>Login here</a></p>";
        } else {
            if ($conn->errno == 1062) {
                $message = "<p style='color:red;'>Error: That email is already registered.</p>";
            } else {
                $message = "<p style='color:red;'>Error: " . $conn->error . "</p>";
            }
        }
    } else {
        $message = "<p style='color:red;'>All fields are required.</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Flight Booking - Register</title>
</head>
<body>
    <h2>Register New Account</h2>
    <?php echo $message; ?>

    <form action="" method="POST">
        <label>Full Name:</label><br>
        <input type="text" name="fullname" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <label>Date of Birth:</label><br>
        <input type="date" name="dob" required><br><br>

        <label>Nationality:</label><br>
        <input type="text" name="nationality" required><br><br>

        <label>Phone:</label><br>
        <input type="text" name="phone" required><br><br>

        <input type="submit" value="Register">
    </form>
    
    <br>
    <a href="index.php">
        <button type="button">Cancel & Return to Home</button>
    </a>
</body>
</html>