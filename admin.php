<?php 
include 'db.php'; 
session_start();

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_POST['create'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $address = $_POST['address'];
    $status = $_POST['status'];

    $sql = "INSERT INTO users(name,age,email,password,address,status) 
            VALUES ('$name','$age','$email','$password','$address','$status')";

    if ($conn->query($sql)) {
        echo "User created successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <style>
body { font-family: Arial; background: #f4f6f9; }
.container { display: flex; gap: 20px; padding: 20px; }
.box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    width: 50%;
}
input, select, textarea, button {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
}
button { background: green; color: white; border: none; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
</style>

</head>
<body>
<h2>Admin Panel</h2>
<div class="container">

<div class="left">
<h3>Create Account</h3>
<form method="POST">
<input type="text" name="name" placeholder="Name" required><br>
<input type="number" name="age" placeholder="Age" required><br>
<input type="email" name="email" placeholder="Email" required><br>
<input type="password" name="password" placeholder="Password" required><br>
<textarea name="address" placeholder="Address"></textarea><br>
<select name="status">
<option value="single">Single</option>
<option value="married">Married</option>
</select><br>
<button name="create">Create</button>
</form>
</div>

<div class="right">
<h3>Users List</h3>
<table border="1">
<tr><th>Name</th><th>Email</th><th>Status</th></tr>

<?php
$result = $conn->query("SELECT * FROM users");
while ($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>{$row['name']}</td>
    <td>{$row['email']}</td>
    <td>{$row['status']}</td>
    </tr>";
}
?>

</table>
</div>

</div>
</body>
</html>