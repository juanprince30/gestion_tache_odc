@extends('include.main')
@section('content')
    
        <h1>Liste des Taches</h1>
        <a href="{{ route ('tache.create')}}">Ajouter une nouvelle tache</a>
        <br><br>
        <table>
            <thead>
                <tr style="border: 2px solid black">
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Categorie</th>
                    <th>Statut</th>
                    <th>Date Debut</th>
                    <th>Date Fin</th>
                    <th>Details</th>
                    <th>Modifier</th>
                    <th> Supprimer</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($tache as $item)
                <tr></tr>
                    <td>{{$item->titre}}</td>
                    <td>{{$item->description}}</td>
                    <td>{{$item->categorie->nom_categorie}}</td>
                    <td>{{$item->statut}}</td>
                    <td>{{$item->date_debut}}</td>
                    <td>{{$item->date_fin}}</td>
                    <td><button class="btn btn-info"><a href="{{ route('tache.show', $item->id) }}">Details</a></button></td>
                    <td><button class="btn btn-secondary"><a href="{{ route('tache.edit', $item->id) }}">Modifier</a></button></td>
                    <td>
                        <form action="{{route('tache.destroy', $item->id) }}" method="POST">   
                                @csrf
                                @method('DELETE')
                              
                                <button class="btn btn-danger" type="submit" onclick="return confirm('Etes vous sure de vouloir supprimer cette Taches?')">Supprimer</button>
                        </form>
                    </td>
    
                        
                </tr>
                @endforeach
            </tbody>
        </table>
        @endsection