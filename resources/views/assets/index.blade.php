<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SysTrack - Inventaire</title>
</head>

<body>

<h1>Inventaire matériel</h1>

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
            <td>{{ $asset->type }}</td>
            <td>{{ $asset->brand }}</td>
            <td>{{ $asset->status }}</td>
            <td>
                <a href="{{ route('assets.edit', $asset) }}">
                    Modifier
                </a>
            </td>
        </tr>

        @endforeach
    </tbody>
</table>

@endif

</body>
</html>
