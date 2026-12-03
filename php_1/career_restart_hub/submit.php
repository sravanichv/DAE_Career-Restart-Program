
<?php

// Connect to the database
require 'db.php';

// Check whether the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive information from the form
    $name = $_POST['name'];
    $email = $_POST['email'];
    $interest = $_POST['interest'];

    // Prepare SQL query
    $sql = "INSERT INTO visitors (name, email, interest)
            VALUES (?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // Connect form values to SQL query
    $stmt->bind_param("sss", $name, $email, $interest);

    // Execute query
    if ($stmt->execute()) {
        echo "<h2>Thank you!</h2>";
        echo "<p>Your information was submitted successfully.</p>";
        echo "<a href='index.php'>Go Back Home</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();

?>
