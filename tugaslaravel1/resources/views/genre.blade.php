<!DOCTYPE html>
<html>
<head>
    <title>Data Genre</title>
</head>
<body>
    <h2>Daftar Genre</h2>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nama Genre</th>
        </tr>
        @foreach ($genres as $g)
            <tr>
                <td>{{ $g['id'] }}</td>
                <td>{{ $g['name'] }}</td>
            </tr>
        @endforeach
    </table>

    <p><a href="/author">Lihat Data Author</a></p>
</body>
</html>
