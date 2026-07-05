<!DOCTYPE html>

<?php
// Connect to the database
$servername= "localhost";
$username = "root";
$password = "";
$dbname = "easyhajj_db";

$con = new mysqli($servername, $username, $password, $dbname);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
?>

<html lang="en">
<head>
    <title>Easy Hajj | Manage Bookings</title>
    <link rel="stylesheet" href="Style.css">
</head>
<body>
    <header>
        <h1>Easy Hajj</h1>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="packages.html">Campaigns</a></li>
                <li><a href="booking.php">Book Now</a></li>
                <li><a href="manage_bookings.php">My Booking</a></li>
                <li><a href="contact.html">Contact US</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <h1>Manage My Bookings</h1>
        <?php
        if (isset($_GET['status']) && isset($_GET['message'])) {
            $status = $_GET['status'];
            $message = urldecode($_GET['message']);
            echo "<p style='color: $status;'>$message</p>";
        }
        ?>
        
        <form method="POST">
            <label>Enter Your Customer ID: <input type="text" name="customerID" required></label>
            <input type="submit" name="check" value="View My Booking">
        </form>

        <?php
		if (isset($_GET['status']) && isset($_GET['message'])) {
        $status = $_GET['status'];
        $message = urldecode($_GET['message']);
        echo "<p style='color: $status;'>$message</p>";
        }

        if (isset($_POST['check'])) {
            $con = new mysqli("localhost", "root", "", "easyhajj_db");
            if ($con->connect_error) die("Connection failed: " . $con->connect_error);

            $customerID = $con->real_escape_string($_POST['customerID']);
            $result = $con->query("SELECT * FROM bookings WHERE customerID = '$customerID'");

            if ($result->num_rows > 0) {
                echo "<h2>Your Booking Details</h2>";
                echo "<table>
                    <tr><th>Customer ID</th><th>Customer Name</th><th>Phone</th><th>Campaign</th><th>Notes</th><th>Actions</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    $notes = htmlspecialchars($row['notes'] ?? ''); // Handle NULL notes
                    echo "<tr>
                        <td>{$row['customerID']}</td>
                        <td>{$row['customerName']}</td>
                        <td>{$row['phone']}</td>
                        <td>{$row['campaign_id']}</td>
                        <td>" . nl2br($notes) . "</td>
                        <td>
                           <form method='POST' action='actions.php'>

                                <input type='text' name='customerID' value='{$row['customerID']}' required>
                                <input type='text' name='customerName' value='{$row['customerName']}' required>
                                <input type='text' name='phone' value='{$row['phone']}' required>
                                <select name='campaign_id'>
                                    <option value='' " . ($row['campaign_id'] == '' ? 'selected' : '') . ">-- Select a Package --</option>
                                    <option value='1' " . ($row['campaign_id'] == 'Package (1)' ? 'selected' : '') . ">Package (1)</option>
                                    <option value='2' " . ($row['campaign_id'] == 'Package (2)' ? 'selected' : '') . ">Package (2)</option>
                                    <option value='3' " . ($row['campaign_id'] == 'Package (3)' ? 'selected' : '') . ">Package (3)</option>
                                    <option value='4' " . ($row['campaign_id'] == 'Package Kidana Al-Wadi Towers' ? 'selected' : '') . ">Package Kidana Al-Wadi Towers</option>
                                </select>
                                <textarea name='notes'>{$notes}</textarea>
                                <input type='submit' name='update' value='Update'>
                            </form>
                            
                            <a href='actions.php?delete={$row['customerID']}' onclick='return confirm(\"Are you sure?\")'>Delete</a>
                        </td>
                    </tr>";
                }
                echo "</table>";
            } else {
                echo "<p style='color: red;'>No bookings found for Customer ID: $customerID</p>";
            }
            $con->close();
        }
        ?>
    </main>
    <footer>
        <p>© 2025 Easy Hajj. All rights reserved.</p>
    </footer>
</body>
</html>