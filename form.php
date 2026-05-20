<?php
include 'koneksi.php';

if(isset($_POST['submit'])){

    $shipment_id = "SHP" . rand(1000,9999);
    $sender_id = "SND" . rand(1000,9999);
    $receiver_id = "RCV" . rand(1000,9999);

    $sender_name = $_POST['sender_name'];
    $sender_phone = $_POST['sender_phone'];
    $sender_address = $_POST['sender_address'];

    $receiver_name = $_POST['receiver_name'];
    $receiver_phone = $_POST['receiver_phone'];
    $receiver_address = $_POST['receiver_address'];

    $item_name = $_POST['item_name'];
    $item_weight = $_POST['item_weight'];

    $payment_method = $_POST['payment_method'];
    $pickup_time = $_POST['pickup_time'];

    mysqli_query($conn,"
        INSERT INTO sender
        VALUES(
            '$sender_id',
            '$sender_name',
            '$sender_phone',
            '$sender_address'
        )
    ");

    mysqli_query($conn,"
        INSERT INTO receiver
        VALUES(
            '$receiver_id',
            '$receiver_name',
            '$receiver_phone',
            '$receiver_address'
        )
    ");

    mysqli_query($conn,"
        INSERT INTO shipment
        VALUES(
            '$shipment_id',
            '$sender_id',
            '$receiver_id',
            '$item_name',
            '$item_weight',
            '$payment_method',
            '$pickup_time'
        )
    ");

    echo "
    <script>
        alert('Shipment berhasil dikirim!');
        window.location='index.php';
    </script>
    ";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengiriman</title>

    <link rel="stylesheet" href="style.css">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->

<nav class="navbar">

    <div class="logo">
        Paxel<span>Express</span>
    </div>

    <div class="nav-menu">

        <a href="index.php">Home</a>
        <a href="form.php">Pengiriman</a>

    </div>

</nav>

<!-- FORM -->

<div class="form-page">

    <div class="form-container">

        <h2>Form Pengiriman</h2>

        <p class="form-desc">
            Silakan isi data pengiriman
            dengan lengkap dan benar.
        </p>

        <form method="POST">

            <!-- PENGIRIM -->

            <div class="input-group">

                <label>Nama Pengirim</label>

                <input
                    type="text"
                    name="sender_name"
                    placeholder="Contoh: Budi Santoso"
                    required
                >

                <small>
                    Isi nama lengkap pengirim.
                </small>

            </div>

            <div class="input-group">

                <label>Nomor HP Pengirim</label>

                <input
                    type="number"
                    name="sender_phone"
                    placeholder="Contoh: 081234567890"
                    required
                >

                <small>
                    Gunakan nomor aktif yang dapat dihubungi.
                </small>

            </div>

            <div class="input-group">

                <label>Alamat Pengirim</label>

                <textarea
                    name="sender_address"
                    placeholder="Contoh: Jl. Melati No. 10 Bekasi"
                    required
                ></textarea>

                <small>
                    Isi alamat lengkap pengirim.
                </small>

            </div>

            <!-- PENERIMA -->

            <div class="input-group">

                <label>Nama Penerima</label>

                <input
                    type="text"
                    name="receiver_name"
                    placeholder="Contoh: Andi Saputra"
                    required
                >

                <small>
                    Isi nama lengkap penerima.
                </small>

            </div>

            <div class="input-group">

                <label>Nomor HP Penerima</label>

                <input
                    type="number"
                    name="receiver_phone"
                    placeholder="Contoh: 089876543210"
                    required
                >

                <small>
                    Gunakan nomor penerima yang aktif.
                </small>

            </div>

            <div class="input-group">

                <label>Alamat Penerima</label>

                <textarea
                    name="receiver_address"
                    placeholder="Contoh: Jl. Anggrek No. 22 Bandung"
                    required
                ></textarea>

                <small>
                    Isi alamat lengkap penerima.
                </small>

            </div>

            <!-- BARANG -->

            <div class="input-group">

                <label>Nama Barang</label>

                <input
                    type="text"
                    name="item_name"
                    placeholder="Contoh: Laptop ASUS / Buku / Sepatu"
                    required
                >

                <small>
                    Tulis nama barang dengan jelas.
                </small>

            </div>

            <div class="input-group">

                <label>Berat Barang</label>

                <input
                    type="number"
                    name="item_weight"
                    placeholder="Contoh: 2000"
                    required
                >

                <small>
                    Berat dalam gram.
                    1000 gram = 1 kg
                </small>

            </div>

            <!-- PEMBAYARAN -->

            <div class="input-group">

                <label>Metode Pembayaran</label>

                <select name="payment_method" required>

                    <option value="">
                        -- Pilih Pembayaran --
                    </option>

                    <option value="COD">
                        COD (Bayar di Tempat)
                    </option>

                    <option value="Transfer">
                        Transfer Bank
                    </option>

                    <option value="E-Wallet">
                        E-Wallet
                    </option>

                </select>

                <small>
                    Pilih metode pembayaran yang tersedia.
                </small>

            </div>

            <!-- PICKUP -->

            <div class="input-group">

                <label>Jadwal Pickup</label>

                <input
                    type="datetime-local"
                    name="pickup_time"
                    required
                >

                <small>
                    Pilih tanggal dan jam penjemputan barang.
                </small>

            </div>

            <!-- HELP -->

            <div class="help-box">

                <h3>Butuh Bantuan?</h3>

                <p>
                    Pastikan seluruh data diisi dengan benar
                    agar proses pengiriman berjalan lancar.
                    Jika masih bingung,
                    hubungi admin PaxelExpress.
                </p>

            </div>

            <button type="submit" name="submit">
                Kirim Shipment
            </button>

        </form>

    </div>

</div>

<script src="script.js"></script>

</body>
</html>