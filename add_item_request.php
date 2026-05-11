<?php
include "../config/db.php";

if($_POST){
    $n=$_POST['name'];
    $c=$_POST['cat'];
    $q=$_POST['qty'];

    $conn->query("INSERT INTO item_requests(name,category,quantity)
    VALUES('$n','$c',$q)");
}
?>

<form method="POST">
<input name="name" placeholder="Item">
<input name="cat" placeholder="Category">
<input name="qty" placeholder="Qty">
<button>Submit</button>
</form>