<?php
session_start();

if(!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<style>
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, #bbf7d0, #84e4c1);
    margin: 0;
    min-height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;
}

/* Main Card */
.container {
    width: 500px;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Title */
h2, h3 {
    text-align: center;
    color: #065f46;
    margin-bottom: 15px;
}

/* Menu Layout */
.menu {
    display: flex;
    flex-direction: column;
    gap: 15px;
    margin-top: 20px;
}

/* Buttons */
.menu-btn {
    display: block;
    width: 70%;              /* reduce width */
    margin: 0 auto;          /* center horizontally */
    text-align: center;
    padding: 10px;
    background: #34d399;
    color: white;
    text-decoration: none;
    border-radius: 8px;
    font-size: 15px;
    transition: 0.3s;
}

.menu-btn:hover {
    background: #059669;
    transform: scale(1.03);
}

.menu-btn.logout {
    position: absolute;
    top: 20px;
    right: 20px;
    width: auto;
    padding: 8px 15px;
    
    /* Changed from red to emerald to match other buttons */
    background: #34d399; 
    color: white;
    border: 1px solid rgba(255, 255, 255, 0.3); /* Soft border for visibility */
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.menu-btn.logout:hover {
    background: #059669; /* Darker green on hover */
    transform: scale(1.05);
}
</style>

<div class="container">
    <a href="logout.php" class="menu-btn logout">🚪 Logout</a>
    <h2>Welcome <?= strtoupper($_SESSION['admin']); ?></h2>
    <h3>Manage Projects</h3>

    <div class="menu">
        <a href="add_project.php" class="menu-btn">➕ Add Project</a>
        <a href="view_project.php" class="menu-btn">📄 View Projects</a>
        
    </div>
</div>