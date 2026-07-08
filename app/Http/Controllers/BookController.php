<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Author;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
{
    $search = $request->search;

    $books = Book::with('category', 'author')
        ->when($search, function ($query) use ($search) {

            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('isbn', 'like', "%{$search}%")
                  ->orWhereHas('category', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('author', function ($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });

        })
        ->latest()
        ->paginate(5);

    return view('books.index', compact('books', 'search'));
}

    public function create()
    {
        $categories = Category::all();
        $authors = Author::all();

        return view('books.create', compact('categories', 'authors'));
    }
    public function store(Request $request)
{
    $data = $request->validate([
        'category_id' => 'required',
        'author_id' => 'required',
        'title' => 'required',
        'isbn' => 'required|unique:books',
        'publisher' => 'nullable',
        'edition' => 'nullable',
        'language' => 'nullable',
        'price' => 'nullable|numeric',
        'quantity' => 'required|integer',
        'rack_no' => 'nullable',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status' => 'required',
    ]);

    if ($request->hasFile('cover_image')) {

        $image = $request->file('cover_image');

        $filename = time() . '.' . $image->getClientOriginalExtension();

        $image->move(public_path('uploads/books'), $filename);

        $data['cover_image'] = 'uploads/books/' . $filename;
    }

    $data['available_quantity'] = $data['quantity'];

    Book::create($data);

    return redirect()
        ->route('books.index')
        ->with('success', 'Book Added Successfully');
}
public function edit(Book $book)
{
    $categories = Category::all();
    $authors = Author::all();

    return view('books.edit', compact('book', 'categories', 'authors'));
}
public function update(Request $request, Book $book)
{
    $data = $request->validate([
        'category_id' => 'required',
        'author_id' => 'required',
        'title' => 'required',
        'isbn' => 'required|unique:books,isbn,' . $book->id,
        'publisher' => 'nullable',
        'edition' => 'nullable',
        'language' => 'nullable',
        'price' => 'nullable|numeric',
        'quantity' => 'required|integer',
        'rack_no' => 'nullable',
        'cover_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'status' => 'required',
    ]);

    if ($request->hasFile('cover_image')) {

        if ($book->cover_image && file_exists(public_path($book->cover_image))) {
            unlink(public_path($book->cover_image));
        }

        $image = $request->file('cover_image');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path('uploads/books'), $filename);

        $data['cover_image'] = 'uploads/books/' . $filename;
    }

    $data['available_quantity'] = $data['quantity'];

    $book->update($data);

    return redirect()->route('books.index')
        ->with('success', 'Book Updated Successfully');
}
public function destroy(Book $book)
{
    if ($book->cover_image && file_exists(public_path($book->cover_image))) {
        unlink(public_path($book->cover_image));
    }

    $book->delete();

    return redirect()->route('books.index')
        ->with('success', 'Book Deleted Successfully');
}
}