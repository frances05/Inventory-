<?php
include "../config/db.php";

if(isset($_GET['id']) && is_numeric($_GET['id'])){

    $id = $_GET['id'];

    $conn->query("UPDATE items SET status='approved' WHERE id=$id");

    header("Location: archived_items.php");
    exit;

} else {
    echo "Invalid or missing ID!";
}
?>