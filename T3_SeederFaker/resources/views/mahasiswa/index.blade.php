<!DOCTYPE html>
<html>
<head>
    <title>Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>DATA MAHASISWA</h1>

    <a href="/mahasiswa/create" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $d)

        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->nim }}</td>
            <td>{{ $d->nama }}</td>
            <td>{{ $d->jurusan }}</td>

            <td>

                <a href="/mahasiswa/{{ $d->id }}/edit"
                   class="btn btn-warning">
                    Edit
                </a>

                <form action="/mahasiswa/{{ $d->id }}"
                      method="POST"
                      style="display:inline;">

                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger">
                        Hapus
                    </button>

                </form>

            </td>

        </tr>

        @endforeach

    </table>

</div>

</body>
</html>