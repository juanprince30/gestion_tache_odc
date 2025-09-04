@extends('include.main')

@section('content')
        <h5>Details de la categorie</h5>
        <ul>
            <li>
                {{$categorie->nom_categorie}}
                --
                {{$categorie->description}}
            </li>
        </ul>
        @endsection