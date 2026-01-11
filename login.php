<?php
session_start(); // hanya sekali di awal

include 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Login</h2>
    <form method="post">
        Matric: <input type="text" name="matric" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
    <p>Register <a href="register.php">here if you have not</a>.</p>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $matric = $_POST['matric'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE matric='$matric'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['matric'] = $matric; // simpan session
        header("Location: view_users.php");
        exit;
    } else {
        echo "Invalid username or password. Try <a href='login.php'>login</a> again.";
    }
}
?>
</body>
</html>