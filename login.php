<?php
include 'db.php';
session_start();

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");
    $row = mysqli_fetch_assoc($result);

    if ($row && password_verify($pass, $row['password'])) {
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $row['username'];
        header("Location: index.php"); // Send them to the game
    } else {
        echo "<script>alert('Invalid Credentials, Comrade.');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>COMMAND LOGIN</title>
    <style>
        body { background: #ffffff; color: #0039a6; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .box { background: #0039a6; color: white; padding: 40px; border-bottom: 10px solid #d52b1e; width: 300px; text-align: center; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
        input { width: 100%; padding: 10px; margin: 10px 0; border: none; }
        button { background: #d52b1e; color: white; border: none; padding: 10px; width: 100%; cursor: pointer; font-weight: bold; }
        a { color: white; font-size: 0.8em; text-decoration: none; }
    </style>
</head>
<body>
    <div class="box">
        <h2>AUTHENTICATE</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">ENTER COMMAND</button>
        </form>
        <br><a href="register.php">New Citizen? Register here.</a>
    </div>
</body>
</html>