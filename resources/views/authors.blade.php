<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <hr>
<<h1>Daftar Penulis</h1>
<table border="1">
    <tr>
        <th>Nama</th>
        <th>Bio</th>
    </tr>
    @foreach ($authors as $item)
    <tr>
        <td>{{ $item['name'] }}</td>
        <td>{{ $item['bio'] }}</td>
    </tr>
    @endforeach
</table>
<a href="/books">Lihat Buku</a> | <a href="/genres">Lihat Genre</a> | <a href="/authors">Lihat Penulis</a>
</body>
</html>