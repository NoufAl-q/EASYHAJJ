<!DOCTYPE html>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "easyhajj_db";

// Create connection
$con = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);

} 
?>   
	

<html lang="en">
<head>
    <title>Easy Hajj | Booking Now</title>
    <link rel="stylesheet" href="Style.css">
    <script>
            document.getElementById('hajjForm').addEventListener('submit', function(event) {
            event.preventDefault();

             const customerName = document.getElementById('customerName').value.trim();
             const phone = document.getElementById('phone').value.trim();
             const campaign = document.getElementById('campaigns').value;

            let errors = [];
            if (customerName === "") errors.push("Please enter your full name.");
            if (phone === "") errors.push("Please enter your phone number.");
            else if (!/^[0-9]{10}$/.test(phone)) errors.push("Phone number must be a 10-digit number.");
            if (campaign === "") errors.push("Please select a campaign.");

            if (errors.length > 0) {
            alert("Please fix the following errors:\n- " + errors.join("\n- "));
            } else {
             this.submit();
             }
            });
    </script>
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

        <form method="POST" action="<?php $_SERVER["PHP_SELF"]; ?>" class="reservation-form" id="hajjForm" >
            <h1>Easy Hajj Rreservation</h1>
			<label for="customerID">Your ID:</label>
			<input type="text"  name="customerID"  maxlength="10" >
            <label for="customerName">Full Name:</label>
            <input type="text"  name="customerName" >
            <label for="phone">Phone Number:</label>
            <input type="tel" name="phone" >
            <label for="campaign_id">Select Campaign:</label>
            <select  name="campaign_id">
                 <option value=''>-- Select a Package --</option>
                 <option value='1' >Package (1)</option>
                 <option value='2' >Package (2)</option>
                 <option value='3'>Package (3)</option>
                 <option value='4' >Package Kidana Al-Wadi Towers</option>
            </select>
            <label for="notes">Notes:</label>
            <textarea  name="notes" rows="4" placeholder="Optional notes..." ></textarea>

         
            <input type="submit" name="add" value="Submit Your Reservation " >
        </form>
        
        <?php
        if (isset ($_POST['add'])) {
            $customerID = $_POST['customerID'];
            $customerName = $_POST['customerName'];
            $phone = $_POST['phone'];
            $campaign_id = $_POST['campaign_id'];
            $notes = $_POST['notes'];

// Server-side validation
            $errors = [];
            if (empty($customerID)) {
                $errors[] = "Please enter your ID.";
            }
            if (empty($customerName)) {
                $errors[] = "Please enter your full name.";
            }
            if (empty($phone)) {
                $errors[] = "Please enter your phone number.";
            } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {
                $errors[] = "Phone number must be a 10-digit number.";
            }
            if (empty($campaign_id)) {
                $errors[] = "Please select a campaign.";
            }

            if (!empty($errors)) {
                echo "<script>alert('Please fix the following errors:\\n- " . implode("\\n- ", $errors) . "');</script>";
            } else {
                // Escape inputs to prevent SQL injection
                $customerID = mysqli_real_escape_string($con, $customerID);
                $customerName = mysqli_real_escape_string($con, $customerName);
                $phone = mysqli_real_escape_string($con, $phone);
                $campaign_id = mysqli_real_escape_string($con, $campaign_id);
                $notes = mysqli_real_escape_string($con, $notes);

                $result = mysqli_query($con, "SELECT * FROM bookings WHERE customerID = '$customerID' AND customerName = '$customerName'");

                if (mysqli_num_rows($result) == 1) {
                    echo "<script>alert('Already there is a booking for this ID.');</script>";
                } else {
                    $sql = "INSERT INTO bookings (customerID, customerName, phone, campaign_id, notes)
                            VALUES ('$customerID', '$customerName', '$phone', '$campaign_id', '$notes')";
                    if (mysqli_query($con, $sql)) {
                        echo "<script>alert('Reservation Submitted Successfully.');</script>";
                    } else {
                        echo "<script>alert('Error submitting reservation: " . mysqli_error($con) . "');</script>";
                    }
                }
            }
        }
        ?>
    </main>
    <footer>
        <p>© 2025 Easy Hajj. All rights reserved.</p>
    </footer>

    <script>
        document.getElementById('hajjForm').addEventListener('add', function(event) {
            event.preventDefault();

            const customerName = document.getElementById('customerName').value.trim();
            const phone = document.getElementById('phone').value.trim();
            const campaign = document.getElementById('campaigns').value;

            let errors = [];
            if (customerName === "") errors.push("Please enter your full name.");
            if (phone === "") errors.push("Please enter your phone number.");
            else if (!/^[0-9]{10}$/.test(phone)) errors.push("Phone number must be a 10-digit number.");
            if (campaign === "") errors.push("Please select a campaign.");

            if (errors.length > 0) {
                alert("Please fix the following errors:\n- " + errors.join("\n- "));
            } else {
                this.submit();
            }
        });
    </script>
</body>
</html>