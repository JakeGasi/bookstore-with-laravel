<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Book Information</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background-color: #f4f7f6; }
        .form-container { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; margin: auto; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn-update { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 16px; }
        .btn-update:hover { background: #0056b3; }
        .back-link { display: block; margin-top: 15px; text-align: center; color: #6c757d; text-decoration: none; }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Update Book Information</h2>

    @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT') <div class="form-group">
            <label for="book_name">Book Name</label>
            <input type="text" name="book_name" id="book_name" value="{{ $book->book_name }}" required>
        </div>

        <div class="form-group">
            <label for="book_author">Book Author</label>
            <input type="text" name="book_author" id="book_author" value="{{ $book->book_author }}" required>
        </div>

        <div class="form-group">
            <label for="book_stock">Book Stock</label>
            <input type="number" name="book_stock" id="book_stock" value="{{ $book->book_stock }}" required>
        </div>

        <div class="form-group">
            <label for="book_date">Book Date</label>
            <input type="date" name="book_date" id="book_date" value="{{ $book->book_date }}" required>
        </div>

        <button type="submit" class="btn-update">Update Information</button>
    </form>

    <a href="{{ route('books.index') }}" class="back-link">Cancel and Go Back</a>
</div>

</body>
</html>