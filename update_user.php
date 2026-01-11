<?php
session_start();
if (!isset($_SESSION['matric'])) {
    header("Location: login.php");
    exit;
}

include 'db.php';

$matric = $_GET['matric'];
$result = mysqli_query($conn, "SELECT * FROM users WHERE matric='$matric'");
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Update User</h2>
    <form method="post">
        Matric: <input type="text" name="matric" value="<?php echo $user['matric']; ?>" readonly><br><br>
        Name: <input type="text" name="name" value="<?php echo $user['name']; ?>"><br><br>
        Access Level:
        <select name="role">
            <option value="student" <?php if($user['role']=="student") echo "selected"; ?>>Student</option>
            <option value="lecturer" <?php if($user['role']=="lecturer") echo "selected"; ?>>Lecturer</option>
        </select><br><br>
        <input type="submit" value="Update">
        <a href="view_users.php">Cancel</a>
    </form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $role = $_POST['role'];
    $sql = "UPDATE users SET name='$name', role='$role' WHERE matric='$matric'";
    mysqli_query($conn, $sql);
    echo "User updated. <a href='view_users.php'>Back to list</a>";
}
?>
</body>
</html>