<!DOCTYPE html>
<html>
<head>
    <title>Form Pendaftaran Pasien</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="navbar">
    <a href="index.php">Pendaftaran</a>
    <a href="asesmen.php">Asesmen</a>
    <a href="laporan.php">Laporan</a>
</div>

<div class="container">
    <h2>Form Pendaftaran Pasien</h2>

    <form action="pasien_save.php" method="POST">
        <h3>Data Pasien</h3>

        <div class="form-group">
            <label>Nama Pasien</label>
            <input type="text" name="nama_pasien" required>
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">Pilih</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label>No HP</label>
            <input type="text" name="no_hp" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" required></textarea>
        </div>

        <h3>Data Kunjungan</h3>

        <div class="form-group">
            <label>Tanggal Kunjungan</label>
            <input type="date" name="tanggal_kunjungan" required>
        </div>

        <div class="form-group">
            <label>Poli Tujuan</label>
            <input type="text" name="poli_tujuan" required>
        </div>

        <div class="form-group">
            <label>Dokter</label>
            <input type="text" name="dokter" required>
        </div>

        <div class="form-group">
            <label>Jenis Pembayaran</label>
            <select name="jenis_pembayaran" required>
                <option value="">Pilih</option>
                <option value="Umum">Umum</option>
                <option value="BPJS">BPJS</option>
                <option value="Asuransi">Asuransi</option>
            </select>
        </div>

        <button type="submit">Simpan Data</button>
        <a class="btn btn-danger" href="index.php">Kembali</a>
    </form>
</div>
</body>
</html>