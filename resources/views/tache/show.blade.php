@extends('include.main')

@section('content')
        <h5>Details de la tache</h5>
        <ul>
            <li>
                Titre: {{$tache->titre}}
                <br>
                --
                Description: {{$tache->description}}
                <br>
                --
                categorie: {{$tache->categorie->nom_categorie}}
                <br>
                --
                statut: {{$tache->statut}}
                <br>
                --
                Date Debut: {{$tache->date_debut}}
                <br>
                --
                Date Fin{{$tache->date_fin}}
                <br>
                --
                Utilisateur: {{ $tache->user->name}}
            </li>
        </ul>
        @endsection