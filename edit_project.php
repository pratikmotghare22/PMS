<?php
include 'db.php';

$id = $_GET['id'];

// Fetch existing data
$result = $conn->query("SELECT * FROM projects WHERE id=$id");
$row = $result->fetch_assoc();

if(isset($_POST['update'])) {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $language = $_POST['language'];
    $member = $_POST['project_member'];
    $guide = $_POST['guided_by'];

    $sql = "UPDATE projects 
            SET title='$title',
                description='$desc',
                language='$language',
                project_member='$member',
                guided_by='$guide'
            WHERE id=$id";

    if($conn->query($sql)) {
    echo "<script>
            alert('Project Updated Successfully');
            window.location.href='view_project.php';
          </script>";
    exit();
}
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
    width: 600px;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Title */
h2, h3 {
    text-align: center;
    color: #065f46;
    margin-bottom: 20px;
}

/* Inputs */
input, textarea,button {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 6px;
    border: 1px solid #ccc;
    box-sizing: border-box;
}

/* Buttons */
button, .btn {
    display: inline-block;
    background: #34d399;
    color: white;
    padding: 8px 15px;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    margin-top: 10px;
}

button:hover, .btn:hover {
    background: #059669;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

th {
    background: #34d399;
    color: white;
    padding: 10px;
}

td {
    padding: 8px;
    border-bottom: 1px solid #ddd;
    text-align: center;
}

/* Home Button */
.home-btn {
    display: inline-block;
    margin-top: 15px;
    background: #34d399;
    color: white;
    padding: 8px 15px;
    border-radius: 6px;
    text-decoration: none;
}

.home-btn:hover {
    background: #059669;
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
    <h3>Edit Project</h3>

    <form method="POST">
          <input type="text" 
               name="title" 
               value="<?= $row['title']; ?>" 
               placeholder="Project Title">

        <textarea name="description" 
                  placeholder="Description"><?= $row['description']; ?></textarea>

        <input type="text" 
               name="language" 
               value="<?= $row['language']; ?>" 
               placeholder="Language">

        <input type="text" 
               name="project_member" 
               value="<?= $row['project_member']; ?>" 
               placeholder="Project Member">

        <input type="text" 
               name="guided_by" 
               value="<?= $row['guided_by']; ?>" 
               placeholder="Guided By">

        <button name="update">Update</button>
    </form>

    <a href="dashboard.php" class="home-btn">🏠 Home</a>
</div>