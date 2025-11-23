<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class BookPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user)
    {
        // Admin (2) or Superadmin (1) can view all books
        return $user->role_id <= 2;
    }

    /**
     * Determine whether the user can view a specific model.
     */
    public function view(User $user, Book $book)
    {
        // Owner OR Admin OR Superadmin
        return $book->library_id == $user->id || $user->role_id <= 2;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user)
    {
        // Only normal user can add books
        return $user->role_id == 3;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Book $book)
    {
        // Only owner can update
        return $book->library_id == $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Book $book)
    {
        // Only owner can delete
        return $book->library_id == $user->id;
    }

    public function restore(User $user, Book $book)
    {
        return false;
    }

    public function forceDelete(User $user, Book $book)
    {
        return false;
    }
}
