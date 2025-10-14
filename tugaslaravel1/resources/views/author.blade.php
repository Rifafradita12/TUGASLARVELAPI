<!DOCTYPE html>
<html>
<head>
    <title>Data Author</title>
</head>
<body>
    <h2>Daftar Author</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Negara</th>
        </tr>
        @foreach ($authors as $a)
            <tr>
                <td>{{ $a['id'] }}</td>
                <td>{{ $a['name'] }}</td>
                <td>{{ $a['country'] }}</td>
            </tr>
        @endforeach
    </table>

    <p><a href="/genre">Lihat Data Genre</a></p>
</body>
</html>
