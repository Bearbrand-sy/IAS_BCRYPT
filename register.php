<?php
require_once "config.php";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    // Using PASSWORD_BCRYPT explicitly
    $password = password_hash(trim($_POST["password"]), PASSWORD_BCRYPT);
    $address = trim($_POST["address"]);
    $contact = trim($_POST["contact_number"]);

    $check_stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        $message = "<span style='color:red;'>Email already registered.</span>";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, address, contact_number) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $password, $address, $contact);
        
        if ($stmt->execute()) {
            $message = "<span style='color:green;'>Account created! <a href='index.php'>Login here</a></span>";
        }
        $stmt->close();
    }
    $check_stmt->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Account</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; padding-top: 50px; background: #f4f4f4; }
        .box { background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); width: 350px; }
        input { width: 100%; padding: 10px; margin: 8px 0; border: 1px solid #ddd; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #28a745; color: white; border: none; cursor: pointer; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Create Account</h2>
        <p><?php echo $message; ?></p>
        <form method="post">
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="text" name="contact_number" placeholder="Contact Number" required>
            <button type="submit">Sign Up</button>
        </form>
        <p><a href="index.php">Back to Login</a></p>
    </div>
</body>
</html>