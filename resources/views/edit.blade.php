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
        <input type="number" name="id" value="{{ $data->id }}" id=""><br />
        <label for="">Nama</label>
        <input type="text" name="nama" value="{{ $data->nama }}" required><br>
        <label for="">Umur</label>
        <input type="number" name="umur" value="{{ $data->umur }}" required><br />
        <label for="">Alamat</label>
        <input type="text" name="alamat" value="{{ $data->alamat }}" required><br />
        <label for="">No Telp</label>
        <input type="tel" name="no_telp" value="{{ $data->no_telp }}" required><br />
        <input type="submit" name="add" id="" value="update data">
    </form>
</body>
</html>
