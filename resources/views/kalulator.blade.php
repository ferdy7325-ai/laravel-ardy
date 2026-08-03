@php
    $a = $_GET['a'] ?? 0;
    $b = $_GET['b'] ?? 0;
    $hasil = 0;
    $tombol = $_GET['proses'] ?? '';

    if ($tombol == 'tambah') {
        $hasil = $a + $b;
    } elseif ($tombol == 'kurang') {
        $hasil = $a - $b;
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kalkulator</title>
</head>
<body>

<form method="GET">
    Angka 1 :
    <input type="number" name="a" value="{{ $a }}">

    <br><br>

    Angka 2 :
    <input type="number" name="b" value="{{ $b }}">

    <br><br>

    Hasil :
    <input type="text" value="{{ $hasil }}" readonly>

    <hr>

    <button type="submit" name="proses" value="tambah">+</button>
    <button type="submit" name="proses" value="kurang">-</button>
    <input type="reset" value="Clear">

</form>

</body>
</html>