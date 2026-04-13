<?php
session_start();
if(!isset($_SESSION["loggedin"])) { header("location: index.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { font-family: sans-serif; margin: 0; background: #eee; }
        nav { background: #333; color: white; padding: 15px; display: flex; justify-content: space-between; }
        .main { display: flex; flex-direction: column; align-items: center; justify-content: center; height: 80vh; }
        .video-box { background: #000; padding: 10px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); }
    </style>
</head>
<body>
    <nav>
        <span>Hello: <strong><?php echo htmlspecialchars($_SESSION["name"]); ?></strong></span>
        <a href="logout.php" style="color: #ff4d4d; text-decoration: none;">Logout</a>
    </nav>

    <div class="main">
        <h1>Welcome to your Dashboard</h1>
        <div class="video-box">
            <video width="640" height="360" controls>
                <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                Your browser does not support the video tag.
            </video>
        </div>
    </div>
</body>
</html>