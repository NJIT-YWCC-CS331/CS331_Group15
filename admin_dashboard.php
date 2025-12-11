<?php
include 'db_connect.php';

$user_sql = "SELECT Passenger_ID, Full_Name, Email, Phone FROM PASSENGER";
$user_result = $conn->query($user_sql);

$res_sql = "SELECT T.Ticket_ID, P.Full_Name, F.Flight_Number, T.Booking_Date, T.Status 
            FROM TICKET T
            JOIN PASSENGER P ON T.Passenger_ID = P.Passenger_ID
            JOIN FLIGHT F ON T.Flight_ID = F.Flight_ID";
$res_result = $conn->query($res_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid black; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div style="text-align: right; padding: 10px; border-bottom: 1px solid #ccc;">
        <span>Logged in as Administrator</span> | 
        <a href="logout.php">
            <button type="button" style="background-color: red; color: white;">Logout</button>
        </a>
    </div>

    <h1>Manager Dashboard</h1>

    <h3>Registered Users</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
        </tr>
        <?php
        if ($user_result->num_rows > 0) {
            while($row = $user_result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["Passenger_ID"]. "</td>
                        <td>" . $row["Full_Name"]. "</td>
                        <td>" . $row["Email"]. "</td>
                        <td>" . $row["Phone"]. "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No users found</td></tr>";
        }
        ?>
    </table>

    <h3>All Reservations</h3>
    <table>
        <tr>
            <th>Ticket ID</th>
            <th>Passenger</th>
            <th>Flight #</th>
            <th>Date</th>
            <th>Status</th>
        </tr>
        <?php
        if ($res_result->num_rows > 0) {
            while($row = $res_result->fetch_assoc()) {
                echo "<tr>
                        <td>" . $row["Ticket_ID"]. "</td>
                        <td>" . $row["Full_Name"]. "</td>
                        <td>" . $row["Flight_Number"]. "</td>
                        <td>" . $row["Booking_Date"]. "</td>
                        <td>" . $row["Status"]. "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No reservations found</td></tr>";
        }
        ?>
    </table>
</body>
</html>