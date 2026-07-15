<!DOCTYPE html>
<html lang="fr">

    <head>
        <meta charset="UTF-8">
        <title>Ajouter un équipement</title>
    </head>

    <body>

        <h1>Ajouter un équipement</h1>

        @if ($errors->any())
            <div>
                <strong>Des erreurs sont présentes :</strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif
        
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
