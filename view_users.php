<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$result = mysqli_query($conn, "SELECT matric, name, role FROM users");
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Users</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>User List</h2>
    <table border="1" cellpadding="8" cellspacing="0" style="border-collapse:collapse;">
        <tr style="background-color:#f2f2f2;">
            <th>Matric</th>
            <th>Name</th>
            <th>Level</th>
            <th>Update</th>
            <th>Delete</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['matric']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['role']; ?></td>
                <td><a href="update_user.php?matric=<?php echo $row['matric']; ?>">Update</a></td>
                <td><a href="delete_user.php?matric=<?php echo $row['matric']; ?>">Delete</a></td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>