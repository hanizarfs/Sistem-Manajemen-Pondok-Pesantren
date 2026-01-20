<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapot Santri</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .container { width: 100%; padding: 20px; }
        .header { text-align: center; font-size: 20px; font-weight: bold; }
        .table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .table, .table th, .table td { border: 1px solid black; }
        .table th, .table td { padding: 8px; text-align: left; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">Rapot Santri</div>

    <table class="table">
        <tr><th>Santri</th><td>{{ $data['santri'] }}</td></tr>
        <tr><th>Kelas</th><td>{{ $data['kelas'] }}</td></tr>
        <tr><th>NISN</th><td>{{ $data['nisn'] }}</td></tr>
        <tr><th>NISM</th><td>{{ $data['nism'] }}</td></tr>
        <tr><th>Nilai Tahsin</th><td>{{ $data['nilaiTahsin'] }}</td></tr>
        <tr><th>Kegiatan</th><td>{{ $data['kegiatan'] }}</td></tr>
        <tr><th>Keterangan</th><td>{{ $data['keterangan'] }}</td></tr>
        <tr><th>Mata Pelajaran</th><td>{{ $data['mataPelajaran'] }}</td></tr>
        <tr><th>Nilai</th><td>{{ $data['nilai'] }}</td></tr>
        <tr><th>Catatan Orang Tua</th><td>{{ $data['catatan'] }}</td></tr>
    </table>
</div>

</body>
</html>
