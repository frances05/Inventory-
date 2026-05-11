<?php
include "../config/db.php";

if(isset($_GET['id']) && is_numeric($_GET['id'])){

    $id = (int) $_GET['id'];

    // update item to archived
    $query = $conn->query("UPDATE items SET status='archived' WHERE id=$id");

    if($query){
        header("Location: view_items.php");
        exit;
    } else {
        echo "Failed to archive item.";
    }

} else {
    echo "Invalid or missing ID.";
}
?>