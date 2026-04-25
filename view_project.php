<?php
include 'db.php';

$result = $conn->query("SELECT * FROM projects");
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

.container {
    width: 800px;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
}

/* Title */
h3 {
    text-align: center;
    color: #065f46;
    margin-bottom: 20px;
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #34d399;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    text-align: center;
    vertical-align: middle;
}

/* Action buttons container */
.action-btns {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
}

/* Common button style */
.action-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    width: 35px;
    height: 35px;
    border-radius: 6px;
    color: white;
    text-decoration: none;
    font-size: 16px;
}

/* Edit button */
.action-btn.edit {
    background: #3b82f6;
}

.action-btn.edit:hover {
    background: #2563eb;
}

/* Delete button */
.action-btn.delete {
    background: #ef4444;
}

.action-btn.delete:hover {
    background: #dc2626;
}

/* Home button */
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
    <h3>Project List</h3>

    <table>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Description</th>
            <th>Language</th>
            <th>Member</th>
            <th>Guided By</th>
            <th>Action</th>
        </tr>

        <?php $i = 1; ?> <!-- ✅ counter added -->

        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $i++; ?></td> 
            <td><?= $row['title']; ?></td>
            <td><?= $row['description']; ?></td>
            <td><?= $row['language']; ?></td>
            <td><?= $row['project_member']; ?></td>
            <td><?= $row['guided_by']; ?></td>
            <td>
                <div class="action-btns">
                    <a href="edit_project.php?id=<?= $row['id']; ?>" 
                       class="action-btn edit" 
                       title="Edit">✏️</a>

                    <a href="delete_project.php?id=<?= $row['id']; ?>" 
                       class="action-btn delete"
                       title="Delete"
                       onclick="return confirm('Are you sure to delete?')">
                       🗑️
                    </a>
                </div>
            </td>
        </tr>
        <?php } ?>
    </table>

    <a href="dashboard.php" class="home-btn">🏠 Home</a>
</div>