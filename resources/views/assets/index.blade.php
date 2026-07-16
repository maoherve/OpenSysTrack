<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SysTrack - Inventaire</title>
</head>

<body>

<h1>Inventaire matériel</h1>

@if (session('success'))
    <div>
        {{ session('success') }}
    </div>
@endif

<a href="{{ route('assets.create') }}">
    Ajouter un équipement
</a>

@if($assets->isEmpty())

    <p>Aucun équipement enregistré.</p>

@else

<table border="1">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Type</th>
            <th>Marque</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        @foreach($assets as $asset)

        <tr>
            <td>{{ $asset->name }}</td>
            <td>{{ $asset->type->label() }}</td>
            <td>{{ $asset->brand }}</td>
            <td>{{ $asset->status->label() }}</td>
            <td>
                <a href="{{ route('assets.edit', $asset) }}">
                    Modifier
                </a>

                <form
                    action="{{ route('assets.destroy', $asset) }}"
                    method="POST"
                    style="display:inline"
                    onsubmit="return confirm('Supprimer cet équipement ?')"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Supprimer
                    </button>
                </form>
            </td>
        </tr>

        @endforeach
    </tbody>
</table>

@endif

</body>
</html>
