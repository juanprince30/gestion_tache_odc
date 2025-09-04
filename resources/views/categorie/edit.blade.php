@extends('include.main')

@section('content')
        <form action="{{ route('categorie.update',$categorie->id) }}" method='POST'>
            @csrf
            @method('PUT')

            <label for="">Nom Categorie:</label>
            <input type="text" name="nom_categorie" value="{{ $categorie->nom_categorie }}" id="nom_categorie" placeholder required>
            <br><br>

            <label for="">Description:</label>
            <textarea name="description" id="description" cols="30" rows="10">{{ $categorie->description }}</textarea>
            <br>
            <button class="btn btn-primary" type="submit" style="margin-left: 45%">Enregistrer</button>
        </form>
        @endsection