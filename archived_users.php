<?php
include "../config/db.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>Archived Users</title>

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

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

th{
    background:#dc3545;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

/* BUTTONS */
a.btn{
    padding:5px 10px;
    border-radius:5px;
    text-decoration:none;
    color:white;
    font-size:13px;
}

.restore{
    background:#28a745;
}

.delete{
    background:#6c757d;
}

.restore:hover{
    background:#1e7e34;
}

.delete:hover{
    background:#5a6268;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>ADMIN</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="add_user.php">👤 Add User</a>
    <a href="archived_users.php">🚫 Archived Users</a>
    <a href="reset_password.php">🔑 Reset Password</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h1>🚫 Archived Users</h1>

<table>
<tr>
<th>Name</th>
<th>Username</th>
<th>Role</th>
<th>Action</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM users WHERE status='archived'");

while($r=$res->fetch_assoc()){
?>
<tr>
<td><?php echo $r['full_name']; ?></td>
<td><?php echo $r['username']; ?></td>
<td><?php echo $r['role']; ?></td>

<td>

<a class="btn restore" href="restore_user.php?id=<?php echo $r['id']; ?>">
♻ Restore
</a>

<a class="btn delete" href="delete_user.php?id=<?php echo $r['id']; ?>">
🗑 Delete
</a>

</td>

</tr>
<?php } ?>

</table>

</div>

</body>
</html>