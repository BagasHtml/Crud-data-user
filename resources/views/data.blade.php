<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body>
   <div class="bg-success m-0">
    <table class="table table-striped table-hover">
        @if (session('success'))
            <p>Berhasil menambahkan data</p>
        @endif
        <thead class="table-light">
            <tr>
                <th scope="col" class="text-center bg-warning p3">ID</th>
                <th scope="col" class="text-center bg-warning p3">Nama</th>
                <th scope="col" class="text-center bg-warning p3">Umur</th>
                <th scope="col" class="text-center bg-warning p3">Alamat</th>
                <th scope="col" class="text-center bg-warning p3">No telp</th>
                <th scope="col" class="text-center bg-warning p3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $d)
            <tr>
                    <td class="text-center bg-transparent text-light justify-content-center">{{ $loop->iteration }}</td>
                    <td class="text-center bg-transparent text-light justify-content-center">{{ $d->nama }}</td>
                    <td class="text-center bg-transparent text-light justify-content-center">{{ $d->umur }}</td>
                    <td class="text-center bg-transparent text-light justify-content-center">{{ $d->alamat }}</td>
                    <td class="text-center bg-transparent text-light justify-content-center">{{ $d->no_telp }}</td>
                    <td class="text-center bg-transparent text-light justify-content-center">
                        <div class="action-buttons">
                            <a href="{{ route("edit", ['id' => $d->id]) }}" class="btn btn-primary"><i class="bi bi-pencil-square"></i> Edit</a> |
                            <form action="{{ route("delete", $d->id) }}" method="POST" style="display: inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" ><i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </div>
                    </td>
            </tr>
            @endforeach
        </tbody>
    </table>
   </div>

   <a href="{{ route("add") }}"><button type="submit" class="btn btn-success"><i class="bi bi-person-fill-add"></i> Tambah User baru</button></a>
</body>
</html>