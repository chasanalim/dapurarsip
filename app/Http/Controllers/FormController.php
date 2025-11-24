<?php

namespace App\Http\Controllers;

use App\Models\Form;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class FormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (!request()->ajax()) {
            return view('pages.forms.index');
        }

        $forms = Form::query();

        return DataTables::of($forms)
            ->addColumn('action', function ($form) {
                return view('pages.forms.partials.actions', compact('form'))->render();
            })
            ->editColumn('description', function ($form) {
                return $form->description ? str($form->description)->limit(50) : '-';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $form = Form::with(['fields' => function ($q) {
            $q->orderBy('section_index')->orderBy('order');
        }])->findOrFail($id);

        // Group fields by section
        $grouped = $form->fields->groupBy('section_index')->map(function ($sectionFields) {
            return $sectionFields->values(); // reset index
        });

        return response()->json([
            'form' => $form,
            'sections' => $grouped,
        ]);


        $form = Form::findOrFail($id);

        return view('pages.forms.show', compact('form'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
