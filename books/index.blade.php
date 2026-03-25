<div class="container">
    <h2>Add New Book</h2>
    
    @if(session('success'))
        <div style="color: green; margin-bottom: 10px;">{{ session('success') }}</div>
    @endif

    <form action="{{ route('books.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Book Name:</label>
            <input type="text" name="book_name" required placeholder="Enter book title">
        </div>

        <div class="form-group">
            <label>Book Author:</label>
            <input type="text" name="book_author" required placeholder="Enter author name">
        </div>

        <div class="form-group">
            <label>Book Stock:</label>
            <input type="number" name="book_stock" required placeholder="0">
        </div>

        <div class="form-group">
            <label>Book Date:</label>
            <input type="date" name="book_date" required>
        </div>

        <button type="submit" style="background: #28a745; color: white; padding: 10px 20px; border: none; cursor: pointer;">
            Save Book
        </button>
    </form>

    <hr>

    <h2>Book List</h2>
    <table border="1" width="100%" style="border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="background: #f4f4f4;">
                <th>ID</th>
                <th>Book Name</th>
                <th>Author</th>
                <th>Stock</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr>
                <td>{{ $book->id }}</td>
                <td>{{ $book->book_name }}</td>
                <td>{{ $book->book_author }}</td>
                <td>{{ $book->book_stock }}</td>
                <td>{{ $book->book_date }}</td>
                <td>
                    <a href="{{ route('books.edit', $book->id) }}">Edit</a> | 
                    
                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="color: red; border: none; background: none; cursor: pointer;" onclick="return confirm('Delete this book?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>