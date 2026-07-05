<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "easyhajj_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$conn ->select_db($dbname);

$sql = "CREATE TABLE IF NOT EXISTS campaigns (
  campaignID INT AUTO_INCREMENT PRIMARY KEY,
  campaignName VARCHAR(100),
  description TEXT,
  price INT
)";

if ($conn->query($sql) ===TRUE){
    echo "Table 'campaigns' created successfully.<br>";
} else {
    echo "Error creating table 'campaigns': " .$conn->error ."<br>";
}


$sql = "CREATE TABLE IF NOT EXISTS bookings (
  customerID INT AUTO_INCREMENT PRIMARY KEY,
  customerName VARCHAR(100),
  phone VARCHAR(20),
  campaign_id INT,
  notes TEXT,
  FOREIGN KEY (campaign_id) REFERENCES campaigns(campaignID)
)";
  
  if ($conn->query($sql) ===TRUE){
      echo "Table 'bookings' created successfully.<br>";
  } else {
      echo "Error creating table 'bookings': " .$conn->error ."<br>";
  }
  
  $conn->close();
  
?>