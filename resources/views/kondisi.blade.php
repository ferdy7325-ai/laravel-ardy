<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kondisi</title>
</head>
<body>
    <h1>Kondisi</h1>
    <p>Ini adalah halaman kondisi.</p>

    @php
        $nama = 'Ardyansyah';
        $nilai = 85;
        echo "Apa kabar, $nama?";
    @endphp

    @if ($nilai >= 80)
        @php
            $ket = "Sangat Baik";
        @endphp
    @else
        @php
            $ket = "Gagal";
        @endphp
    @endif

    <br>

    <h2>Siswa {{ $nama }} dengan nilai {{ $nilai }} dinyatakan {{ $ket }}</h2>

</body>
</html>
