@extends('include.main')
@section('content')
    
        <h1>Liste des Categorie de Tache</h1>
        <a href="{{ route ('categorie.create')}}">Ajouter</a>
        <br><br>
        <ul>
            @foreach ($categorie as $item)
            <li>
                {{$item->nom_categorie}}
                --
                {{$item->description}}
    
                   
                <form action="{{route('categorie.destroy', $item->id) }}" method="POST">   
                    @csrf
                    @method('DELETE')
            <button class="btn btn-info"><a href="{{ route('categorie.show', $item->id) }}">Details</a></button>
            <button class="btn btn-secondary"><a href="{{ route('categorie.edit', $item->id) }}">Modifier</a></button>
                    
                    <button class="btn btn-danger" type="submit" onclick="return confirm('Etes vous sure de vouloir supprimer cette categorie?')">Supprimer</button>
                </form>
            </li>
            @endforeach
        </ul>
        @endsection