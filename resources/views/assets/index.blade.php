<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SysTrack - Inventaire</title>
</head>

<body>

<h1>Inventaire matériel</h1>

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
        </tr>
    </thead>

    <tbody>
        @foreach($assets as $asset)

        <tr>
            <td>{{ $asset->name }}</td>
            <td>{{ $asset->type }}</td>
            <td>{{ $asset->brand }}</td>
            <td>{{ $asset->status }}</td>
        </tr>

        @endforeach
    </tbody>
</table>

@endif

</body>
</html>
