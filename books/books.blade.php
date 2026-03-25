<!DOCTYPE html>
<html>
<head>
    <title>Books</title>
</head>
<body>
    <h1>Books List</h1>

    <a href="{{ route('books.create') }}">Add Book</a>

    <br><br>

    @foreach($books as $book)
        <p>{{ $book->book_name }}</p>
    @endforeach
</body>
</html>