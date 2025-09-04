@extends('include.main')

@section('content')
    

        <h1>Enregistrer une Tache</h1>

        <form action="{{ route('tache.store') }}" method='POST'>
            @csrf
            <label for="">titre :</label>
            <input class="form-control" type="text" name="titre" id="titre" required>
            <br><br>

            <label for="">Description:</label>
            <textarea class="form-control" name="description" id="description" cols="30" rows="10"></textarea>
            <br><br>
            <label for="">statut :</label>
            <select class="form-control" name="statut" id="statut">
                <option value="" selected disabled hidden>CHOISIR</option>
                <option value="Terminer">Terminer</option>
                <option value="Non Terminer">Non Terminer</option>
                <option value="En cours">En cours</option>
            </select>
            <br><br>
            <label for="">date debut :</label>
            <input class="form-control" type="date" name="date_debut" id="date_debut">
            <br>
            <label for="">date fin :</label>
            <input class="form-control" type="date" name="date_fin" id="date_fin">
            <br><br>
            <label for="">Categorie de la tache: </label>
            <select class="form-control" name="categorie_id" id="categorie_id" required>
                <option value="" selected disabled hidden>Selectionner une categorie</option>
                @foreach ($categorie as $item)
                    <option value="{{ $item->id }}"> {{ $item->nom_categorie}} </option> 
                @endforeach
            </select>
            

            <br>
            <button class="btn btn-primary" type="submit" style="margin-left: 45%">Enregistrer</button>
        </form>
        @endsection