<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Form - Add</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
    <form action="{{ route('data.store') }}" method="POST">
        @csrf
        <label for="">Nama</label>
        <input type="text" name="nama" required><br>
        <label for="">Umur</label>
        <input type="number" name="umur" required><br />
        <label for="">Alamat</label>
        <input type="text" name="alamat" required><br />
        <label for="">No Telp</label>
        <input type="tel" name="no_telp" required><br /><br />
        <button class="btn btn-primary"><i class="bi bi-person-fill-add"></i> Tambah </button>
    </form>
</body>
</html>
