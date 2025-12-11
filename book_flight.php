<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$flight_info = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    $flight_id = $_POST['flight_id'];
    $seat = $_POST['seat'];
    $class = $_POST['class'];
    $booking_date = date("Y-m-d");

    $ticket_sql = "INSERT INTO TICKET (Passenger_ID, Flight_ID, Booking_Date, Travel_Class, Seat_Number, Status) 
                   VALUES ('$user_id', '$flight_id', '$booking_date', '$class', '$seat', 'Confirmed')";
    
    if ($conn->query($ticket_sql) === TRUE) {
        $new_ticket_id = $conn->insert_id;

        $payment_sql = "INSERT INTO PAYMENT (Ticket_ID, Payment_Date, Method, Amount) 
                        VALUES ('$new_ticket_id', '$booking_date', 'Credit Card', '150.00')";
        $conn->query($payment_sql);

        $message = "<h2>Booking Confirmed!</h2>
                    <p>You are booked on Flight ID: $flight_id</p>
                    <p><strong>Seat:</strong> $seat ($class)</p>
                    <a href='profile.php'><button>View My Bookings</button></a>";
    } else {
        $message = "<p style='color:red;'>Error: " . $conn->error . "</p>";
    }
}

elseif (isset($_GET['flight_id'])) {
    $flight_id = $_GET['flight_id'];
    
    $sql = "SELECT F.Flight_Number, A1.City AS Dep, A2.City AS Arr 
            FROM FLIGHT F
            JOIN AIRPORT A1 ON F.Departure_Airport = A1.Airport_ID
            JOIN AIRPORT A2 ON F.Arrival_Airport = A2.Airport_ID
            WHERE F.Flight_ID = '$flight_id'";
    $result = $conn->query($sql);
    $flight_info = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head><title>Complete Booking</title></head>
<body>
    
    <?php 
    if (!empty($message)) {
        echo $message;
    } 
    elseif ($flight_info) { 
    ?>
        <h2>Confirm Booking</h2>
        <p><strong>Flight:</strong> <?php echo $flight_info['Flight_Number']; ?></p>
        <p><strong>Route:</strong> <?php echo $flight_info['Dep']; ?> to <?php echo $flight_info['Arr']; ?></p>

        <form method="POST" action="">
            <input type="hidden" name="flight_id" value="<?php echo $_GET['flight_id']; ?>">
            
            <label>Choose Class:</label><br>
            <select name="class">
                <option value="Economy">Economy</option>
                <option value="Business">Business</option>
                <option value="First">First Class</option>
            </select>
            <br><br>

            <label>Enter Seat Number:</label><br>
            <input type="text" name="seat" placeholder="e.g. 14A" required>
            <br><br>

            <input type="submit" value="Confirm & Pay">
        </form>
        <br>
        <a href="search_flights.php">Cancel</a>

    <?php 
    } else {
        echo "<p>Invalid flight selection. <a href='search_flights.php'>Go back</a></p>";
    } 
    ?>

</body>
</html>