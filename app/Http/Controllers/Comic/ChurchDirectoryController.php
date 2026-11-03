<?php

namespace App\Http\Controllers\Comic;

use App\Comic\Access\ComicNavigation;
use App\Comic\Access\ComicScope;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ChurchDirectoryController extends Controller
{
    public function index(ComicScope $scope): View
    {
        $user = $this->authenticatedUser();

        return view('comic.churches.index', [
            'user' => $user,
            'groups' => ComicNavigation::groups($user, 'churches'),
            'churches' => $scope->churches($user)->orderBy('name')->get(),
            'scoped' => ! $scope->seesAll($user),
        ]);
    }
}
