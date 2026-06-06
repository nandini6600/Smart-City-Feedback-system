<?php
include 'db.php';
$result = $conn->query("SELECT * FROM feedback ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="admin-bg">

<div class="overlay">
    <div class="container">
        <h2>Admin Dashboard</h2>

        <div class="table-box">
            <table>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Category</th>
                    <th>Message</th>
                    <th>Location</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>
                            <td>{$row['id']}</td>
                            <td>{$row['name']}</td>
                            <td>{$row['email']}</td>
                            <td>{$row['phone']}</td>
                            <td>{$row['category']}</td>
                            <td>{$row['message']}</td>
                            <td>{$row['location']}</td>
                            <td>{$row['status']}</td>
                            <td>
                                <a class='status-btn pending-btn' href='update_status.php?id={$row['id']}&status=Pending'>Pending</a>
                                <a class='status-btn progress-btn' href='update_status.php?id={$row['id']}&status=In Progress'>In Progress</a>
                                <a class='status-btn resolved-btn' href='update_status.php?id={$row['id']}&status=Resolved'>Resolved</a>
                                <a class='status-btn delete-btn' href='delete_feedback.php?id={$row['id']}' onclick=\"return confirm('Delete this feedback?')\">Delete</a>
                            </td>
                        </tr>";
                    }
                } else {
                    echo "<tr><td colspan='9'>No feedback found</td></tr>";
                }
                ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>