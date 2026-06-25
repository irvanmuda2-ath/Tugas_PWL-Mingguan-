<!DOCTYPE html>
<html>
<head>
    <title>Edit Dosen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h1>Edit Dosen</h1>

    <form action="/dosen/{{ $data->id }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>NIDN</label>

            <input type="text"
                   name="nidn"
                   class="form-control"
                   value="{{ $data->nidn }}">
        </div>

        <div class="mb-3">
            <label>Nama</label>

            <input type="text"
                   name="nama"
                   class="form-control"
                   value="{{ $data->nama }}">
        </div>

        <button class="btn btn-success">
            Update
        </button>

    </form>

</div>

</body>
</html>