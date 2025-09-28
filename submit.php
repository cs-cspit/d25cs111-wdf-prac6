<?php
// Get form data
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

// Store data in a text file
$file = fopen("registrations.txt", "a");  // append mode
fwrite($file, "Name: $name | Email: $email | Password: $password\n");
fclose($file);

// Confirm submission
echo "<h2>Registration Successful!</h2>";
echo "<p>Thank you, $name. Your details have been saved.</p>";
?>

