<?php
// Database connection settings
$servername = "localhost"; // Change if your DB is hosted elsewhere
$username = "root"; // Your MySQL username
$password = ""; // Your MySQL password
$dbname = "restaurant_db"; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$guests = $_POST['guests'];
$date = $_POST['date'];
$time = $_POST['time'];
$table_number = $_POST['table_number'];

// Insert data into database
$sql = "INSERT INTO table_bookings (name, email, phone, guests, booking_date, booking_time, table_number)
        VALUES ('$name', '$email', '$phone', '$guests', '$date', '$time', '$table_number')";

if ($conn->query($sql) === TRUE) {
    echo "<script>
            alert('Booking successful!');
            window.location.href = 'index.html';
          </script>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
