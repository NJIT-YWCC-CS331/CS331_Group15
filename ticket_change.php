<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ticket_id = $_POST['ticket_id'];
    $change_type = $_POST['change_type'];
    $new_seat = $_POST['new_seat'] ?? '';

    $user_id = $_SESSION['user_id'];
    $today = date("Y-m-d");

    $check_sql = "SELECT * FROM TICKET WHERE Ticket_ID = '$ticket_id' AND Passenger_ID = '$user_id'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        
        if ($change_type == "Cancellation") {
            $update_sql = "UPDATE TICKET SET Status = 'Cancelled' WHERE Ticket_ID = '$ticket_id'";
            $conn->query($update_sql);
            
            $log_sql = "INSERT INTO TICKET_CHANGE (Ticket_ID, Change_Date, Change_Type) 
                        VALUES ('$ticket_id', '$today', 'Cancellation')";
            $conn->query($log_sql);
            
            $message = "<p style='color:red;'>Ticket #$ticket_id has been cancelled.</p>";
        }
        
        elseif ($change_type == "Seat Change" && !empty($new_seat)) {
            $update_sql = "UPDATE TICKET SET Seat_Number = '$new_seat' WHERE Ticket_ID = '$ticket_id'";
            $conn->query($update_sql);

            $log_sql = "INSERT INTO TICKET_CHANGE (Ticket_ID, Change_Date, Change_Type) 
                        VALUES ('$ticket_id', '$today', 'Seat Change ($new_seat)')";
            $conn->query($log_sql);

            $message = "<p style='color:green;'>Seat updated to $new_seat successfully.</p>";
        }

    } else {
        $message = "<p style='color:red;'>Error: Invalid Ticket ID or Permission Denied.</p>";
    }
}

$ticket_info = null;
if (isset($_GET['ticket_id'])) {
    $tid = $_GET['ticket_id'];
    $sql = "SELECT T.Ticket_ID, F.Flight_Number, T.Seat_Number, T.Status 
            FROM TICKET T JOIN FLIGHT F ON T.Flight_ID = F.Flight_ID 
            WHERE T.Ticket_ID = '$tid'";
    $result = $conn->query($sql);
    $ticket_info = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head><title>Modify Ticket</title></head>
<body>
    <h2>Modify Ticket</h2>
    <?php echo $message; ?>

    <?php if ($ticket_info && $ticket_info['Status'] != 'Cancelled'): ?>
        <p><strong>Flight:</strong> <?php echo $ticket_info['Flight_Number']; ?></p>
        <p><strong>Current Seat:</strong> <?php echo $ticket_info['Seat_Number']; ?></p>

        <form method="POST" action="">
            <input type="hidden" name="ticket_id" value="<?php echo $ticket_info['Ticket_ID']; ?>">
            
            <label>Action:</label>
            <select name="change_type" required>
                <option value="Seat Change">Change Seat</option>
                <option value="Cancellation">Cancel Flight</option>
            </select>
            <br><br>

            <label>New Seat (If changing):</label>
            <input type="text" name="new_seat" placeholder="e.g. 15B">
            <br><br>

            <input type="submit" value="Submit Change">
        </form>
    <?php elseif ($ticket_info && $ticket_info['Status'] == 'Cancelled'): ?>
        <p style="color:red;">This ticket is already cancelled and cannot be modified.</p>
    <?php else: ?>
        <p>No ticket selected.</p>
    <?php endif; ?>

    <br>
    <a href="profile.php"><button>Back to Profile</button></a>
</body>
</html>