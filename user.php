<?php session_start(); ?>

<?php
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<style>
body { font-family: Arial; background: #f4f6f9; }
.card {
    width: 400px;
    margin: 100px auto;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
</style>
<html>
<body>
<h2>Welcome <?php echo $user['name']; ?></h2>
<p><b>Age:</b> <?php echo $user['age']; ?></p>
<p><b>Email:</b> <?php echo $user['email']; ?></p>
<p><b>Address:</b> <?php echo $user['address']; ?></p>
<p><b>Status:</b> <?php echo $user['status']; ?></p>
</body>
</html>