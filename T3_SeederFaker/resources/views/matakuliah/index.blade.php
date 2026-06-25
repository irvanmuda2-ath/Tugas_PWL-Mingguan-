<!DOCTYPE html>
<html>
<head>
    <title>Matakuliah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>DATA MATAKULIAH</h1>

    <a href="/matakuliah/create" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>Kode MK</th>
            <th>Nama MK</th>
            <th>SKS</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $d)

        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->kode_mk }}</td>
            <td>{{ $d->nama_mk }}</td>
            <td>{{ $d->sks }}</td>

            <td>

                <a href="/matakuliah/{{ $d->id }}/edit"
                   class="btn btn-warning">
                    Edit
                </a>

                <form action="/matakuliah/{{ $d->id }}"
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