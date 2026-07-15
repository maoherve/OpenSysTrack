<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Modifier un équipement</title>
</head>

    <body>

        <h1>Modifier un équipement</h1>

        <form method="POST" action="{{ route('assets.update', $asset) }}">

            @csrf
            @method('PUT')

            @include('assets._form')

            <br>

            <button type="submit">
                Enregistrer les modifications
            </button>

        </form>

        <br>

        <a href="{{ route('assets.index') }}">
            Retour à l'inventaire
        </a>

    </body>
</html>
