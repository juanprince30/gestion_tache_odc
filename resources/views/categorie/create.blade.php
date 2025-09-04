@extends('include.main')

@section('content')
    

        <h1>Categorie de Tache</h1>

        <form action="{{ route('categorie.store') }}" method='POST'>
            @csrf
            <label for="">Nom Categorie:</label>
            <input type="text" name="nom_categorie" id="nom_categorie" required>
            <br><br>

            <label for="">Description:</label>
            <textarea name="description" id="description" cols="30" rows="10"></textarea>
            <br>
            <button class="btn btn-primary" type="submit" style="margin-left: 45%">Enregistrer</button>
        </form>
        @endsection