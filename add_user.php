<?php
include "../config/db.php";

if($_POST){

    $name = $_POST['name'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role = $_POST['role'];

    $conn->query("INSERT INTO users(full_name,username,password,role,status)
    VALUES('$name','$username','$password','$role','active')");

    echo "<script>alert('User Added!');window.location='dashboard.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add User</title>

<style>
body{
    margin:0;
    font-family: Arial;
    background:#f4f6f9;
}

/* SIDEBAR */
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

/* FORM */
.form-box{
    background:white;
    width:400px;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

input, select{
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
    <a href="add_user.php">👤 Add User</a>
    <a href="archived_users.php">🚫 Archived Users</a>
    <a href="reset_password.php">🔑 Reset Password</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h1>👤 Add User</h1>

<div class="form-box">

<form method="POST">

<label>Full Name</label>
<input type="text" name="name" required>

<label>Username</label>
<input type="text" name="username" required>

<label>Password</label>
<input type="password" name="password" required>

<label>Role</label>
<select name="role">
    <option value="user">User</option>
    <option value="admin">Admin</option>
</select>

<button type="submit">Add User</button>

</form>

</div>

</div>

</body>
</html>