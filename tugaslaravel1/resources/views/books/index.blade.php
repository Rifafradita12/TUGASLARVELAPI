<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
</head>
<body>
    <h1>Books List</h1>
    <ul>
        @foreach ($books as $book)
            <li>
                <strong>{{ $book->title }}</strong> by {{ $book->author->name }} ({{ $book->year }})
                <br>
                {{ $book->description }}
            </li>
        @endforeach
    </ul>
</body>
</html>
