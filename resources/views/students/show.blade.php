<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Siswa</title>
</head>
<body>
    <h1>{{ $student['nama'] }}</h1>
    <img src="{{ $student['foto'] }}" alt="{{ $student['nama'] }}" width="200">
    <p>Kelas: {{ $student['kelas'] }}</p>
    <p>Hobi: {{ $student['hobi'] }}</p>
    <p>Deskripsi: {{ $student['deskripsi'] }}</p>
    <a href="/students">Kembali ke Daftar Siswa</a>
</body>
</html>