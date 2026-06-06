<?php
include 'db.php';

$success = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $category = $_POST['category'];
    $message = $_POST['message'];
    $location = $_POST['location'];

    $sql = "INSERT INTO feedback (name, email, phone, category, message, location)
            VALUES ('$name', '$email', '$phone', '$category', '$message', '$location')";

    if ($conn->query($sql) === TRUE) {
        $success = true;
    } else {
        $error = $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback Submitted</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="form-bg">

<div class="overlay">
    <div class="container">

        <div class="welcome-box">
            <?php if ($success) { ?>
                <h1 class="main-title">Thank You ✅</h1>
                <p class="subtitle">Your feedback has been submitted successfully.</p>
            <?php } else { ?>
                <h1 class="main-title">Something went wrong ❌</h1>
                <p class="subtitle"><?php echo $error; ?></p>
            <?php } ?>
        </div>

        <div class="top-links">
            <a href="feedback.php" class="btn">Submit Another</a>
            <a href="index.php" class="btn">Back to Home</a>
        </div>

    </div>
</div>

</body>
</html>