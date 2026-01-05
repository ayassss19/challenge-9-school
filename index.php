<!DOCTYPE html>
<html lang="en">

<!-- Tambahan komentar untuk commit baru -->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar API PHP</title>
</head>
<body>
    <h1>Message Form</h1>
    <form action="submit.php" method="POST">
        <label>Nama :</label>
        <input type="text" name="nama"> <br>

        <label>Email :</label>
        <input type="text" name="email"> <br>

        <label>Nomor Telepon :</label>
        <input type="text" name="telepon"> <br>

        <label>Pesan :</label>
        <textarea name="pesan"></textarea> <br>

        <button type="submit">Kirim</button>
    </form>
</body>
</html>