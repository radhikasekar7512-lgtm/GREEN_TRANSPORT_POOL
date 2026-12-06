<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Receive form details safely
    $name = htmlspecialchars($_POST["name"] ?? "");
    $usn = htmlspecialchars($_POST["usn"] ?? "");
    $email = htmlspecialchars($_POST["email"] ?? "");
    $phone = htmlspecialchars($_POST["phone"] ?? "");
    $gender = htmlspecialchars($_POST["gender"] ?? "");
    $start = htmlspecialchars($_POST["start"] ?? "");
    $destination = htmlspecialchars($_POST["destination"] ?? "");
    $travel_date = htmlspecialchars($_POST["travel_date"] ?? "");
    $topic = htmlspecialchars($_POST["topic"] ?? "");
    $message = htmlspecialchars($_POST["message"] ?? "");

} else {
    die("Please submit the registration form first.");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>🌱 Green Transport Pool</h1>
</header>

<section class="about">

    <h2>Registration Details</h2>

    <h3>Your registration has been received!</h3>

    <p><strong>Name:</strong> <?php echo $name; ?></p>
    <p><strong>USN:</strong> <?php echo $usn; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Phone:</strong> <?php echo $phone; ?></p>
    <p><strong>Gender:</strong> <?php echo $gender; ?></p>
    <p><strong>Starting Location:</strong> <?php echo $start; ?></p>
    <p><strong>Destination:</strong> <?php echo $destination; ?></p>
    <p><strong>Travel Date:</strong> <?php echo $travel_date; ?></p>
    <p><strong>Ride Type:</strong> <?php echo $topic; ?></p>
    <p><strong>Message:</strong> <?php echo $message; ?></p>

    <a href="index.html">Back to Home</a>

</section>

<footer>
    <p>© 2026 Green Transport Pool | Team 3</p>
</footer>

</body>
</html>