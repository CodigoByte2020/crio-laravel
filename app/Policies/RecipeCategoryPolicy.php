<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\RecipeCategory;
use Illuminate\Auth\Access\HandlesAuthorization;

class RecipeCategoryPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:RecipeCategory');
    }

    public function view(AuthUser $authUser, RecipeCategory $recipeCategory): bool
    {
        return $authUser->can('View:RecipeCategory');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:RecipeCategory');
    }

    public function update(AuthUser $authUser, RecipeCategory $recipeCategory): bool
    {
        return $authUser->can('Update:RecipeCategory');
    }

    public function delete(AuthUser $authUser, RecipeCategory $recipeCategory): bool
    {
        return $authUser->can('Delete:RecipeCategory');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:RecipeCategory');
    }

    public function restore(AuthUser $authUser, RecipeCategory $recipeCategory): bool
    {
        return $authUser->can('Restore:RecipeCategory');
    }

    public function forceDelete(AuthUser $authUser, RecipeCategory $recipeCategory): bool
    {
        return $authUser->can('ForceDelete:RecipeCategory');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:RecipeCategory');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:RecipeCategory');
    }

    public function replicate(AuthUser $authUser, RecipeCategory $recipeCategory): bool
    {
        return $authUser->can('Replicate:RecipeCategory');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:RecipeCategory');
    }

}