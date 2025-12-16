<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Ini Cita-cita Siswa 🙀</h1>
    @foreach($cita2 as $cit)
    <ul><li>{{ $cit }}</li></ul>
    @endforeach
</body>
</html>