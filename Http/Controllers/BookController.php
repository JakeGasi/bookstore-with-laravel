<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('books.index', compact('books'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'book_name' => 'required',
            'book_author' => 'required',
            'book_stock' => 'required|integer',
            'book_date' => 'required|date',
        ]);

        Book::create($data);
        return redirect()->back()->with('success', 'Book added!');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'book_name' => 'required',
            'book_author' => 'required',
            'book_stock' => 'required|integer',
            'book_date' => 'required|date',
        ]);

        $book->update($data);
        return redirect()->route('books.index')->with('success', 'Book updated!');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->back()->with('success', 'Book deleted!');
    }
}