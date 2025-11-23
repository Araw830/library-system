<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // GET all books of user's library
    public function index(Request $request)
    {
        $books = Book::where('library_id', $request->library_id)->get();

        return response()->json($books);
    }

      // Create book
      public function store(Request $request)
      {
          $request->validate([
              'title' => 'required',
              'author' => 'required',
              'ISBN' => 'required',
          ]);

          $book = Book::create([
              'title' => $request->title,
              'author' => $request->author,
              'ISBN' => $request->ISBN,
              'description' => $request->description,
              'published_year' => $request->published_year,
              'library_id' => $request->library_id,  // request se lo
          ]);

          return response()->json([
              'message' => 'Book added successfully',
              'book' => $book,
          ]);
      }

      // Update book
      public function update(Request $request, $id)
      {
          $book = Book::findOrFail($id);

          // Enforce policy
          $this->authorize('update', $book);

          $book->update($request->all());

          return response()->json(['message' => 'Book updated', 'book' => $book]);
      }

      // Delete book
      public function destroy($id)
      {
          $book = Book::findOrFail($id);

          // Enforce policy
          $this->authorize('delete', $book);

          $book->delete();

          return response()->json(['message' => 'Book removed']);
      }
}
