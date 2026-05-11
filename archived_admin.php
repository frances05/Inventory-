<?php
include "../config/db.php";
session_start();

$res = $conn->query("SELECT * FROM users WHERE role='admin' AND status='archived'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Archived Admin</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    margin:0;
    padding:20px;
}

table{
    width:100%;
    background:white;
    border-collapse:collapse;
}

th{
    background:#dc3545;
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

<h2>🗑 Archived Admins</h2>

<?php if(isset($_GET['msg'])){ ?>
<p style="color:green;">Admin moved to archive successfully!</p>
<?php } ?>

<table>
<tr>
<th>Username</th>
<th>Status</th>
</tr>

<?php while($row=$res->fetch_assoc()){ ?>
<tr>
<td><?= htmlspecialchars($row['username']) ?></td>
<td><?= $row['status'] ?></td>
</tr>
<?php } ?>

</table>

<br>
<a href="dashboard.php">⬅ Back</a>

</body>
</html>