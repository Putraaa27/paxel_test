<?php
include 'koneksi.php';

$data = mysqli_query($conn,"
SELECT
shipment.shipment_id,
sender.sender_name,
sender.sender_phone,
receiver.receiver_name,
receiver.receiver_phone,
shipment.item_name,
shipment.item_weight,
shipment.payment_method,
shipment.pickup_time

FROM shipment

JOIN sender
ON shipment.sender_id = sender.sender_id

JOIN receiver
ON shipment.receiver_id = receiver.receiver_id
");

$totalShipment = mysqli_num_rows($data);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar">

<div class="logo">
Paxel<span>Express</span>
</div>

<div class="nav-menu">

<a href="index.php">Home</a>
<a href="form.php">Pengiriman</a>
<a href="admin.php">Admin</a>

</div>

</nav>

<div class="admin-page">

<div class="admin-container">

<h1>Dashboard Pengiriman</h1>

<p class="subtitle">
Data customer pengiriman.
</p>

<div class="stats-container">

<div class="stats-card">

<h3>Total Shipment</h3>

<h2>
<?= $totalShipment; ?>
</h2>

</div>

</div>

<div class="search-box">

<input
type="text"
id="searchInput"
placeholder="Cari data shipment..."
>

</div>

<table id="shipmentTable">

<tr>

<th>ID</th>
<th>Pengirim</th>
<th>No HP</th>
<th>Penerima</th>
<th>Barang</th>
<th>Berat</th>
<th>Pembayaran</th>

</tr>

<?php while($row = mysqli_fetch_assoc($data)) : ?>

<tr>

<td><?= $row['shipment_id']; ?></td>

<td><?= $row['sender_name']; ?></td>

<td><?= $row['sender_phone']; ?></td>

<td><?= $row['receiver_name']; ?></td>

<td><?= $row['item_name']; ?></td>

<td><?= $row['item_weight']; ?> gram</td>

<td><?= $row['payment_method']; ?></td>

</tr>

<?php endwhile; ?>

</table>

</div>

</div>

<script src="script.js"></script>

</body>
</html>