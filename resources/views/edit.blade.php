<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Form - Edit</title>
</head>
<body>
    <form action="{{ route('update', $data->id) }}" method="POST">
        @csrf
        @method('PUT') 
        <label for="">ID</label>
        <input type="number" name="id"><br />
        <label for="">Nama</label>
        <input type="text" name="nama" required><br>
        <label for="">Umur</label>
        <input type="number" name="umur" required><br />
        <label for="">Alamat</label>
        <input type="text" name="alamat" required><br />
        <label for="">No Telp</label>
        <input type="tel" name="notelp" required><br />
        <input type="submit" name="add" id="">
    </form>
</body>
</html>
