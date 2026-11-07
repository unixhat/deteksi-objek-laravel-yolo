<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Deteksi Objek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container py-5">
        <h2 class="mb-4">Deteksi Objek Laravel 13 AI</h2>
        <form action="detect" method="post" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <input type="file" name="image" class="form-control">
            </div>
            <button class="btn btn-primary">Deteksi Objek</button>
        </form>

        @isset($objects)
        <div class="mt-5">
            <h4>Hasil Deteksi</h4>
            <ul>
                @foreach ($objects as $obj)
                <li>{{ $obj }}</li>
                @endforeach
            </ul>
        </div>
        @endisset
    </div>
</body>
</html>
