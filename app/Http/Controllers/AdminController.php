<?php

namespace App\Http\Controllers;

use App\Models\Library;

class AdminController extends Controller
{
    // View all user libraries
    public function index()
    {
        return Library::with('books')->get();
    }

    // View books from a specific user's library
    public function viewLibrary($id)
    {
        return Library::with('books')->where('user_id', $id)->first();
    }
}
