<?php
session_start();
include "../config/db.php";
?>

<h2>User</h2>

<a href="add_item_request.php">Request Item</a><br><br>

<?php
$res=$conn->query("SELECT * FROM items WHERE status='approved'");
while($r=$res->fetch_assoc()){
    echo $r['name']." - ".$r['quantity']."<br>";
}
?>

<a href="../auth/logout.php">Logout</a>