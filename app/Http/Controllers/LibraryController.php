<?php

namespace App\Http\Controllers;

use App\Models\LocationLibrary;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Filter libraries based on user's association in userloclibforcol table
        $libraries = LocationLibrary::withCount('locations')
            ->whereHas('userLocLibForCols', function ($query) use ($user) {
                $query->where('User_id', $user->ID);
            })
            ->orderBy('Name')
            ->get();

        return view('pages.library.index', compact('libraries'));
    }

    public function show($id)
    {
        $user = Auth::user();

        // Ensure the library is associated with the current user
        $library = LocationLibrary::with('locations')
            ->whereHas('userLocLibForCols', function ($query) use ($user) {
                $query->where('User_id', $user->ID);
            })
            ->findOrFail($id);

        return view('pages.library.show', compact('library'));
    }
}
