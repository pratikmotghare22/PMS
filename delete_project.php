<?php
include 'db.php';

$id = (int) $_GET['id'];

$sql = "DELETE FROM projects WHERE id=$id";

if($conn->query($sql)) {
    echo "<script>
            alert('Project Deleted Successfully');
            window.location.href='view_project.php';
          </script>";
}
?>