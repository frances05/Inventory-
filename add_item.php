<?php
include "../config/db.php";

if($_POST){
    $n = $_POST['name'];
    $c = $_POST['category'];
    $q = $_POST['quantity'];

    $conn->query("INSERT INTO items(name,category,quantity,status)
    VALUES('$n','$c','$q','approved')");

    echo "<script>alert('Item Added!');window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Item</title>

<style>
body{
    margin:0;
    font-family: Arial;
    background:#f4f6f9;
}

/* SIDEBAR STYLE SAME */
.sidebar{
    width:220px;
    height:100vh;
    background:#1e1e2f;
    position:fixed;
    padding-top:20px;
}

.sidebar h2{
    color:white;
    text-align:center;
}

.sidebar a{
    display:block;
    color:white;
    padding:12px;
    text-decoration:none;
}

.sidebar a:hover{
    background:#343a40;
}

/* MAIN */
.main{
    margin-left:220px;
    padding:20px;
}

/* FORM DESIGN */
.form-box{
    background:white;
    padding:20px;
    width:400px;
    border-radius:10px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

input{
    width:100%;
    padding:10px;
    margin:10px 0;
    border:1px solid #ccc;
    border-radius:5px;
}

button{
    width:100%;
    padding:10px;
    background:#007bff;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#0056b3;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>ADMIN</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_item.php">➕ Add Item</a>
    <a href="view_items.php">📦 View Item</a>
    <a href="update_item.php">✏ Update Item</a>
    <a href="archived_items.php">🗑 Archived Items</a>
    <a href="restore_item.php">♻ Restore Items</a>
    <a href="add_user.php">👤 Add User</a>
    <a href="reset_password.php">🔑 Reset Password</a>
    <a href="approve_item.php">✔ Approve Items</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h1>➕ Add Item</h1>

<div class="form-box">

<form method="POST">

<label>Item Name</label>
<input type="text" name="name" required>

<label>Category</label>
<input type="text" name="category" required>

<label>Quantity</label>
<input type="number" name="quantity" required>

<button type="submit">Add Item</button>

</form>

</div>

</div>

</body>
</html>