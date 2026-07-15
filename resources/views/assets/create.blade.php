<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <title>Ajouter un équipement</title>
    </head>

    <body>

        <h1>Ajouter un équipement</h1>

        <form method="POST" action="{{ route('assets.store') }}">

            @csrf

            @include('assets._form')

            <br>

            <button type="submit">
                Enregistrer
            </button>

        </form>

        <br>

        <a href="{{ route('assets.index') }}">
            Retour à l'inventaire
        </a>

    </body>
</html>
