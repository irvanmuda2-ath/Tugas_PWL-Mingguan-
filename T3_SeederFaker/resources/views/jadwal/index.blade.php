<!DOCTYPE html>
<html>
<head>
    <title>Jadwal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>DATA JADWAL</h1>

    <a href="/jadwal/create" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Dosen ID</th>
            <th>Matakuliah ID</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Ruangan</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $d)

        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->dosen_id }}</td>
            <td>{{ $d->matakuliah_id }}</td>
            <td>{{ $d->hari }}</td>
            <td>{{ $d->jam }}</td>
            <td>{{ $d->ruangan }}</td>

            <td>

                <a href="/jadwal/{{ $d->id }}/edit"
                   class="btn btn-warning">
                    Edit
                </a>

                <form action="/jadwal/{{ $d->id }}"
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