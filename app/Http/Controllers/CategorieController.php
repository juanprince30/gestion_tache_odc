<?php

namespace App\Http\Controllers;

use App\Models\categorie;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categorie = categorie::all();
        return view('categorie.index', compact('categorie'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('categorie.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        request()->validate([
            'nom_categorie'=>'required',
        ]);
        categorie::create($request->all());

        return redirect()->route('categorie.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $categorie = categorie::findOrFail($id);
        return view('categorie.show',compact('categorie'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $categorie = categorie::findOrFail($id);
        return view('categorie.edit', compact('categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $categorie= categorie::findOrFail($id);
        request()->validate([
            'nom_categorie'=>'required',
        ]);
        $input = $request->all();
        $categorie->update($input);

        return redirect()->route('categorie.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        categorie::destroy($id);
        return redirect()->route('categorie.index');
    }
}
