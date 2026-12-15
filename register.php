
<?php

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $usn = trim($_POST["usn"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $start = trim($_POST["start_location"] ?? "");
    $destination = trim($_POST["destination"] ?? "");
    $date = trim($_POST["travel_date"] ?? "");
    $ride = trim($_POST["ride_type"] ?? "");
    $message = trim($_POST["message"] ?? "");

    if (
        $name == "" ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        !preg_match("/^[0-9]{10}$/", $phone) ||
        $start == "" ||
        $destination == "" ||
        strcasecmp($start, $destination) == 0 ||
        $date == "" ||
        $ride == ""
    ) {
        die("Please enter valid registration details.");
    }

    $sql = "INSERT INTO registrations
    (name, usn, email, phone, gender,
    start_location, destination, travel_date,
    ride_type, message)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "ssssssssss",
        $name,
        $usn,
        $email,
        $phone,
        $gender,
        $start,
        $destination,
        $date,
        $ride,
        $message
    );

    if ($stmt->execute()) {

        echo "<h1>Registration Successful!</h1>";
        echo "<h2>Welcome to Green Transport Pool</h2>";

        echo "<p>Name: " . htmlspecialchars($name) . "</p>";
        echo "<p>USN: " . htmlspecialchars($usn) . "</p>";
        echo "<p>Email: " . htmlspecialchars($email) . "</p>";
        echo "<p>Phone: " . htmlspecialchars($phone) . "</p>";
        echo "<p>Starting Location: " . htmlspecialchars($start) . "</p>";
        echo "<p>Destination: " . htmlspecialchars($destination) . "</p>";
        echo "<p>Travel Date: " . htmlspecialchars($date) . "</p>";
        echo "<p>Ride Type: " . htmlspecialchars($ride) . "</p>";

    } else {
        echo "Registration failed.";
    }

    $stmt->close();
    $conn->close();

} else {
    echo "Invalid request.";
}

?>
