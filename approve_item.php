<?php
include "../config/db.php";

/* APPROVE ACTION */
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // update request to approved
    $conn->query("UPDATE item_requests SET status='approved' WHERE id=$id");

    // get item data
    $r = $conn->query("SELECT * FROM item_requests WHERE id=$id")->fetch_assoc();

    // insert to items table
    $conn->query("INSERT INTO items(name,category,quantity,status)
    VALUES(
        '{$r['name']}',
        '{$r['category']}',
        '{$r['quantity']}',
        'approved'
    )");

    header("Location: approve_item.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Approve Items</title>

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
    background:#007bff;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

/* BUTTON */
a.btn{
    padding:5px 10px;
    background:#28a745;
    color:white;
    border-radius:5px;
    text-decoration:none;
}

a.btn:hover{
    background:#1e7e34;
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
    <a href="approve_item.php">✔ Approve Items</a>
    <a href="archived_items.php">🗑 Archived Items</a>
    <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- MAIN -->
<div class="main">

<h1>✔ Approve Added Items</h1>

<table>
<tr>
<th>Name</th>
<th>Category</th>
<th>Quantity</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM item_requests WHERE status='pending'");

while($r=$res->fetch_assoc()){
?>
<tr>
<td><?php echo $r['name']; ?></td>
<td><?php echo $r['category']; ?></td>
<td><?php echo $r['quantity']; ?></td>

<td style="color:orange;font-weight:bold;">
PENDING
</td>

<td>
<a class="btn" href="approve_item.php?id=<?php echo $r['id']; ?>">
Approve
</a>
</td>

</tr>
<?php } ?>

</table>

</div>

</body>
</html>