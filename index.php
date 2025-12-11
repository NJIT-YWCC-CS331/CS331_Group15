<!DOCTYPE html>
<html>
<head>
    <title>Flight Booking System</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding-top: 50px; }
        .btn {
            display: inline-block;
            padding: 10px 20px;
            margin: 10px;
            text-decoration: none;
            color: white;
            background-color: #007BFF;
            border-radius: 5px;
            font-size: 16px;
        }
        .btn-green { background-color: #28a745; }
        .btn-gray { background-color: #6c757d; }
    </style>
</head>
<body>
    <h1>Welcome to the Flight Ticket Booking System</h1>
    <p>Please choose an option below to proceed:</p>

    <a href="login.php" class="btn">Passenger Login</a>
    <a href="register.php" class="btn btn-green">Register New Account</a>
    <br><br>
    
    <hr style="width: 50%; margin: 20px auto;">
    
    <p>Are you a system administrator?</p>
    <a href="admin_login.php" class="btn btn-gray">Manager Login</a>
</body>
</html>