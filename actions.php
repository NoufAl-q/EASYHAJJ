<?php
// Connect to the database
$con = new mysqli("localhost", "root", "", "easyhajj_db");

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}


// Handle booking update
if (isset($_POST['update'])) {
    $customerID = $con->real_escape_string($_POST['customerID']);
    $customerName = $con->real_escape_string($_POST['customerName']);
    $phone = $con->real_escape_string($_POST['phone']);
    $campaign_id = $con->real_escape_string($_POST['campaign_id']);
    $notes = $con->real_escape_string($_POST['notes']);

    $updateQuery = "UPDATE bookings 
                    SET customerName = '$customerName', 
                        phone = '$phone', 
                        campaign_id = '$campaign_id', 
                        notes = '$notes' 
                    WHERE customerID = '$customerID'";

    if ($con->query($updateQuery) === TRUE) {
        $message = urlencode("Booking updated successfully.");
        header("Location: manage_bookings.php?status=green&message=$message");
    } else {
        $message = urlencode("Error updating booking: " . $con->error);
        header("Location: manage_bookings.php?status=red&message=$message");
    }
    exit();
}

// Handle booking deletion
if (isset($_GET['delete']) ) {
    $customerID = $con->real_escape_string($_GET['delete']);


    $deleteQuery = "DELETE FROM bookings 
                    WHERE customerID = '$customerID'";

    if ($con->query($deleteQuery) === TRUE) {
        $message = urlencode("Booking deleted successfully.");
        header("Location: manage_bookings.php?status=green&message=$message");
    } else {
        $message = urlencode("Error deleting booking: " . $con->error);
        header("Location: manage_bookings.php?status=red&message=$message");
    }
    exit();
}

$con->close();
?>

<html>
    <body>


Booking updated successfully.

</body>
</html>
