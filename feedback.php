<!DOCTYPE html>
<html>
<head>
    <title>Submit Feedback</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="form-bg">

<div class="bg-slider">
    <div class="slide slide1"></div>
    <div class="slide slide2"></div>
    <div class="slide slide3"></div>
</div>

<div class="overlay">
    <div class="container form-center">

        <div class="welcome-box">
            <h2>Welcome 👋</h2>
            <p>Submit your complaint and help make your city cleaner and smarter.</p>
        </div>

        <form action="submit_feedback.php" method="POST">
            <input type="text" name="name" placeholder="Enter your name" required><br><br>
            <input type="email" name="email" placeholder="Enter your email" required><br><br>
            <input type="text" name="phone" placeholder="Enter your phone number" required><br><br>

            <select name="category" required>
                <option value="">Select Category</option>
                <option value="Garbage Issue">Garbage Issue</option>
                <option value="Water Problem">Water Problem</option>
                <option value="Road Damage">Road Damage</option>
                <option value="Street Light">Street Light</option>
                <option value="Suggestion">Suggestion</option>
                <option value="Other">Other</option>
            </select><br><br>

            <textarea name="message" placeholder="Describe your issue..." rows="5" required></textarea><br><br>
            <input type="text" name="location" placeholder="Enter your area/location" required><br><br>

            <button type="submit" class="btn">Submit Feedback</button>
            <a class="btn" href="index.php">Back to Home</a>
        </form>

    </div>
</div>

</body>
</html>