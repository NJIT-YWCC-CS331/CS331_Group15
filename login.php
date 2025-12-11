<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT Passenger_ID, Full_Name, Password FROM PASSENGER WHERE Email = '$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['Password'])) {
            $_SESSION['user_id'] = $row['Passenger_ID'];
            $_SESSION['user_name'] = $row['Full_Name'];
            header("Location: profile.php");
            exit();
        } else {
            $error = "Invalid Password.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Passenger Login</title></head>
<body>
    <h2>Passenger Login</h2>
    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    
    <form method="POST" action="">
        <label>Email:</label><br>
        <input type="email" name="email" required><br><br>
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>

    <br>
    <a href="index.php">
        <button type="button">Back to Home</button>
    </a>
</body>
</html>