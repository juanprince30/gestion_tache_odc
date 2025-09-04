@extends('include.main')

@section('content')
    

        <h1>Enregistrer une Tache</h1>

        <form action="{{ route('tache.update', $tache->id ) }}" method='POST'>
            @csrf
            @method('PUT')
            <label for="">titre :</label>
            <input class="form-control" type="text" name="titre" id="titre" value="{{ $tache->titre}}" required>
            <br><br>

            <label for="">Description:</label>
            <textarea class="form-control" name="description" id="description" cols="30" rows="10">{{ $tache->description}}</textarea>
            <br><br>
            <label for="">statut :</label>
            <input class="form-control" type="text" name="statut" id="statut" value="{{ $tache->statut}}" >
            <br><br>
            <label for="">date debut :</label>
            <input class="form-control" type="date" name="date_debut" id="date_debut" value="{{ $tache->date_debut}}">
            <br>
            <label for="">date fin :</label>
            <input class="form-control" type="date" name="date_fin" id="date_fin" value="{{ $tache->date_fin}}">
            <br><br>
            <label for="">Categorie de la tache: </label>
            <select class="form-control" name="categorie_id" id="categorie_id" required>
                <option value="" >Selectionner une categorie</option>
                @foreach ($categorie as $item)
                    <option value="{{ $item->id }}" {{ old('categorie_id') == $item->id ? 'selected' : '' }}> {{ $item->nom_categorie}} </option> 
                @endforeach
            </select>
            

            <br>
            <button class="btn btn-primary" type="submit" style="margin-left: 45%">Enregistrer</button>
        </form>
        @endsection