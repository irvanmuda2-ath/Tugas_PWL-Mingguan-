<!DOCTYPE html>
<html>
<head>
    <title>Dosen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>DATA DOSEN</h1>

    <a href="/dosen/create" class="btn btn-primary mb-3">
        Tambah Data
    </a>

    <table class="table table-bordered">

        <tr>
            <th>ID</th>
            <th>NIDN</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        @foreach($data as $d)

        <tr>
            <td>{{ $d->id }}</td>
            <td>{{ $d->nidn }}</td>
            <td>{{ $d->nama }}</td>

            <td>

                <a href="/dosen/{{ $d->id }}/edit"
                   class="btn btn-warning">
                    Edit
                </a>

                <form action="/dosen/{{ $d->id }}"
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