<?php

namespace App\Http\Controllers;

use App\Models\LocationLibrary;
use Illuminate\Support\Facades\Auth;

class LibraryController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Filter berdasarkan users.location_ids (menggantikan userloclibforcol)
        $libraries = LocationLibrary::withCount('locations')
            ->accessibleBy($user)
            ->orderBy('Name')
            ->get();

        return view('pages.library.index', compact('libraries'));
    }

    public function show($id)
    {
        $user = Auth::user();

        // Pastikan user memiliki akses ke perpustakaan ini
        $library = LocationLibrary::with('locations')
            ->accessibleBy($user)
            ->findOrFail($id);

        return view('pages.library.show', compact('library'));
    }
}
