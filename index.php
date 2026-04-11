<?php 
include __DIR__ . '/db.php'; 
session_start(); 

$error = "";

if (isset($_POST['login'])) {
    // ✅ Trim inputs (fix hidden space issue)
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // ✅ Check if user exists
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // ✅ Verify bcrypt password
        if (password_verify($password, $user['password'])) {

            $_SESSION['user'] = $user;

            if ($user['role'] == 'admin') {
                header("Location: admin.php");
            } else {
                header("Location: user.php");
            }
            exit();

        } else {
            $error = "Incorrect password!";
        }

    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<style>
body {
    font-family: Arial;
    background: #f4f6f9;
}
.login-box {
    width: 300px;
    margin: 100px auto;
    padding: 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    text-align: center;
}
input, button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
}
button {
    background: #007bff;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover {
    background: #0056b3;
}
.error { 
    color: red; 
    font-size: 14px;
}
</style>
</head>

<body>

<div class="login-box">
<h2>Login</h2>

<?php if ($error): ?>
<p class="error"><?php echo $error; ?></p>
<?php endif; ?>

<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

<br>
<a href="google-login.php">Login with Google</a>

</div>

</body>
</html>