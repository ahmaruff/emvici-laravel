<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::all();

        $data = [
            "books" => $books,
        ];

        return view("books.index",$data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("books.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            "title" => ["required", "string"],
            "author" => ["required", "string"],
        ];

        $request->validate($rules);
        $book = Book::create($request->only("title", "author"));

        return redirect()->route("books.index");
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $data = [
            "book" => $book,
        ];

        return view("books.show",$data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $data = [
            "book" => $book,
        ];

        return view("books.edit",$data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $rules = [
            "title" => ["required", "string"],
            "author" => ["required", "string"],
        ];

        $request->validate($rules);

        $book->update($request->only(["title", 'author']));

        return redirect()->route("books.show", $book->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $rules = [
            "title" => ["required", "string"],
            "author" => ["required", "string"],
        ];

        $book->delete();
        return redirect()->route("books.index");
    }
}
