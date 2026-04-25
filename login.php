<?php
session_start();
include 'db.php';

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
    } else {
        echo "<p style='color:red; font-weight:bold;'>Invalid Username or Password</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PMS-Login</title>

    <style>
   html, body {
    height: 100%;
    margin: 0;
    }

    body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, #bbf7d0, #34d399);

    display: flex;
    justify-content: center;
    align-items: center;
    }

    .title 
    {
    text-align: center;
    color: #333;
    font-weight: 600;
    margin-bottom: 20px;
    }

    .container {
    width: 320px;
    padding: 30px 25px;
    background: #ffffff;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }

    .container:hover {
    transform: translateY(-5px);
    }

    input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 8px;
    box-sizing: border-box; /* 🔥 IMPORTANT */
    }

    input:focus {
    border-color: #34d399;
    box-shadow: 0 0 5px rgba(102,126,234,0.5);
    }

    button {
    width: 100%;
    padding: 10px;
    margin-top: 10px;
    background: linear-gradient(135deg, #34d399, #764ba2);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
    }

    button:hover {
    opacity: 0.9;
    transform: scale(1.02);
    }
    </style>
</head>

<body>

<div class="container">
    <h2 class="title">Admin Login</h2>

    <?php if(isset($error)) { ?>
        <p class="error"><?php echo $error; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button name="login">Login</button>
    </form>
</div>

</body>
</html>