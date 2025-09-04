<?php

namespace App\Http\Controllers;

use App\Models\categorie;
use App\Models\Tache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TacheController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tache=Tache::with('categorie')->get();
        return view('tache.index', compact('tache'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categorie= categorie::select('id','nom_categorie')->get();
        return view('tache.create', compact('categorie'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        request()->validate([
            'titre'=>'required',
            'categorie_id'=> 'required',
        ]);
        $user_id=Auth::id();
        $input= $request->all();
        $input['user_id']= $user_id;

        Tache::create($input);

        return redirect()->route('tache.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tache = Tache::findOrFail($id);
        return view('tache.show',compact('tache'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tache = Tache::findOrFail($id);
        $categorie= categorie::all();
        return view('tache.edit', compact('tache', 'categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $tache= Tache::findOrFail($id);
        request()->validate([
            'titre'=>'required',
            'categorie_id'=>'required',
        ]);
        $input = $request->all();
        $tache->update($input);

        return redirect()->route('tache.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        Tache::destroy($id);
        return redirect()->route('tache.index');
    }
}
