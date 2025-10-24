<?php
namespace App\Policies;

use App\Models\User;
use App\Models\Category;
use Illuminate\Auth\Access\HandlesAuthorization;

class CategoryPolicy
{
    use HandlesAuthorization;

    // Allow admin users to do anything
    public function before(User $user, $ability)
    {
        if ($user->is_admin) {
            return true;
        }
    }

    public function viewAny(User $user)
    {
        return true; // any authenticated user can list
    }

    public function view(User $user, Category $category)
    {
        return true; // any authenticated user can view
    }

    public function create(User $user)
    {
        return $user->is_admin; // only admin can create
    }

    public function update(User $user, Category $category)
    {
        return $user->is_admin; // only admin can update
    }

    public function delete(User $user, Category $category)
    {
        return $user->is_admin; // only admin can delete
    }
}
