<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT * FROM PASSENGER WHERE Passenger_ID = $user_id";
$result = $conn->query($sql);
$user = $result->fetch_assoc();

$ticket_sql = "SELECT T.Ticket_ID, F.Flight_Number, T.Seat_Number, T.Booking_Date, T.Status, A.City AS Dest 
               FROM TICKET T
               JOIN FLIGHT F ON T.Flight_ID = F.Flight_ID
               JOIN AIRPORT A ON F.Arrival_Airport = A.Airport_ID
               WHERE T.Passenger_ID = $user_id";
$tickets = $conn->query($ticket_sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <style>
        body { font-family: sans-serif; }
        .container { width: 80%; margin: auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome, <?php echo $user['Full_Name']; ?></h1>
        
        <p>
            <a href="search_flights.php">Book a New Flight</a> | 
            <a href="logout.php">Logout</a>
        </p>
        
        <h3>Account Details</h3>
        <p><strong>Email:</strong> <?php echo $user['Email']; ?></p>
        <p><strong>Phone:</strong> <?php echo $user['Phone']; ?></p>
        <p><strong>Nationality:</strong> <?php echo $user['Nationality']; ?></p>

        <h3>My Flight History</h3>
        <table>
            <tr>
                <th>Ticket ID</th>
                <th>Flight #</th>
                <th>Destination</th>
                <th>Seat</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            if ($tickets->num_rows > 0) {
                while($row = $tickets->fetch_assoc()) {
                    echo "<tr>
                            <td>".$row['Ticket_ID']."</td>
                            <td>".$row['Flight_Number']."</td>
                            <td>".$row['Dest']."</td>
                            <td>".$row['Seat_Number']."</td>
                            <td>".$row['Booking_Date']."</td>
                            <td>".$row['Status']."</td>
                            <td>
                                <a href='ticket_change.php?ticket_id=".$row['Ticket_ID']."'>Modify/Cancel</a>
                            </td>
                        </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No flights booked yet.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>