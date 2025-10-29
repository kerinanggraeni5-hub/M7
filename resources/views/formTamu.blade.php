<!DOCTYPE html>
<html lang="en">
<head>
    <title>Form Input Tamu</title>
</head>
<body>
    <h2>Input Data Tamu</h2>

    <form action="/simpanTamu" method="POST">
        @csrf
        <label>Nama Tamu</label><br>
        <input type="text" name="namatamu"><br><br>

        <label>Nomor Kamar</label><br>
        <input type="text" name="nomorkamar"><br><br>

        <label>Tanggal Checkin</label><br>
        <input type="date" name="checkin"><br><br>

        <label>Tanggal CheckOut</label><br>
        <input type="date" name="checkout"><br><br>

        <label>Status Pembayaran</label><br>
        <input type="text" name="statuspembayaran"><br><br>

        <button type="submit">Simpan Tamu</button>
    </form>
</body>
</html>