<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <center>
        <h1>biodata</h1>
        <table border="1">
            <tr>
                <td>no</td>
                <td>nama lengkap</td>
                <td>jenis kelamin</td>
                <td>tempat tinggal</td>
                <td>tanggal lahir</td>
                <td>agama</td>
                <td>telepon</td>
            </tr>
            @foreach($biodata as $bio)
                <tr>
                    <td>{{$bio->id}}</td>
                    <td>{{$bio->nama_lengkap}}</td>
                    <td>{{$bio->jenis_kelamin}}</td>
                    <td>{{$bio->tempat_lahir}}</td>
                    <td>{{$bio->tanggal_lahir}}</td>
                    <td>{{$bio->agama}}</td>
                    <td>{{$bio->telepon}}</td>
                </tr>
            @endforeach
        </table>
    </center>
</body>
</html>