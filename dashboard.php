<?php
include "../config/db.php";
session_start();

// SECURITY CHECK
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'superadmin'){
    die("ACCESS DENIED");
}

$page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html>
<head>
<title>Super Admin Dashboard</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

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

.sidebar a:hover{background:#343a40;}
.active{background:#007bff;}

.main{
    margin-left:220px;
    padding:20px;
}

.header{
    background:#007bff;
    color:white;
    padding:20px;
    border-radius:10px;
}

.cards{
    display:flex;
    gap:15px;
    margin-top:20px;
}

.card{
    flex:1;
    padding:15px;
    color:white;
    border-radius:10px;
    text-align:center;
}

.blue{background:#007bff;}
.red{background:#dc3545;}

.add-btn{
    display:inline-block;
    padding:10px;
    background:#28a745;
    color:white;
    text-decoration:none;
    margin:10px 0;
    border-radius:5px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
}

th{
    background:#343a40;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    text-align:center;
}
</style>

</head>
<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>SUPER ADMIN</h2>

    <a href="superadmin_dashboard.php">🏠 Dashboard</a>
    <a href="add_admin.php">➕ Add Admin</a>
    <a href="archived_admin.php">🗑 Archived</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<div class="header">
    <h2>Super Admin Panel</h2>
</div>

<!-- CARDS -->
<div class="cards">

<div class="card blue">
<h3>Total Admin</h3>
<p>
<?php
echo $conn->query("SELECT COUNT(*) as total FROM users WHERE role='admin'")->fetch_assoc()['total'];
?>
</p>
</div>

<div class="card red">
<h3>Archived Admin</h3>
<p>
<?php
echo $conn->query("SELECT COUNT(*) as total FROM users WHERE role='admin' AND status='archived'")->fetch_assoc()['total'];
?>
</p>
</div>

</div>

<a class="add-btn" href="add_admin.php">+ Add Admin</a>

<table>
<tr>
<th>Username</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM users WHERE role='admin' AND status='active'");

while($r=$res->fetch_assoc()){
?>
<tr>
<td><?= htmlspecialchars($r['username']) ?></td>
<td><?= $r['status'] ?></td>

<td>
<a href="archive_admin.php?id=<?= $r['id'] ?>">Archive</a> 
</td>

</tr>
<?php } ?>

</table>

</div>

</body>
</html>