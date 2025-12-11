<?php
session_start();
include 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$airports = [];
$res = $conn->query("SELECT Airport_ID, City, Airport_Code FROM AIRPORT");
while($row = $res->fetch_assoc()) $airports[] = $row;
?>

<!DOCTYPE html>
<html>
<head><title>Search Flights</title></head>
<body>
    <h2>Search for Flights</h2>
    <form method="GET" action="">
        <label>From:</label>
        <select name="from_id" required>
            <option value="">Select Departure</option>
            <?php foreach ($airports as $a) echo "<option value='{$a['Airport_ID']}'>{$a['City']} ({$a['Airport_Code']})</option>"; ?>
        </select>
        <label>To:</label>
        <select name="to_id" required>
            <option value="">Select Arrival</option>
            <?php foreach ($airports as $a) echo "<option value='{$a['Airport_ID']}'>{$a['City']} ({$a['Airport_Code']})</option>"; ?>
        </select>
        <input type="submit" value="Find Flights">
    </form>
    <hr>

    <?php
    if (isset($_GET['from_id']) && isset($_GET['to_id'])) {
        $from = intval($_GET['from_id']);
        $to = intval($_GET['to_id']);

        $sql = "SELECT F.Flight_ID, F.Flight_Number, F.Departure_Time, F.Arrival_Time, F.Duration_Minutes, 
                       A1.City AS DepCity, A2.City AS ArrCity
                FROM FLIGHT F
                JOIN AIRPORT A1 ON F.Departure_Airport = A1.Airport_ID
                JOIN AIRPORT A2 ON F.Arrival_Airport = A2.Airport_ID
                WHERE F.Departure_Airport = ? AND F.Arrival_Airport = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $from, $to);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            echo "<h3>Available Flights</h3><table border='1' cellpadding='10'>";
            echo "<tr><th>Flight #</th><th>Route</th><th>Departure</th><th>Action</th></tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['Flight_Number']) . "</td>
                        <td>" . htmlspecialchars($row['DepCity']) . " to " . htmlspecialchars($row['ArrCity']) . "</td>
                        <td>" . htmlspecialchars($row['Departure_Time']) . "</td>
                        <td><a href='book_flight.php?flight_id=" . $row['Flight_ID'] . "'>Book Now</a></td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No flights found.</p>";
        }
        $stmt->close();
    }
    ?>
    <br><a href="profile.php"><button>Back to Profile</button></a>
</body>
</html>