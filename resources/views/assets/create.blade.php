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

        <label>
            Nom :
            <input type="text" name="name">
        </label>

        <br>

        <label>
            Type :
            <input type="text" name="type">
        </label>

        <br>

        <label>
            Marque :
            <input type="text" name="brand">
        </label>

        <br>

        <label>
            Modèle :
            <input type="text" name="model">
        </label>

        <br>

        <label>
            Numéro de série :
            <input type="text" name="serial_number">
        </label>

        <br>

        <label>
            Statut :
            <input type="text" name="status" value="active">
        </label>

        <br>

        <label>
            Prix :
            <input type="number" step="0.01" name="purchase_price">
        </label>

        <br>

        <label>
            Notes :
            <textarea name="notes"></textarea>
        </label>

        <br>

        <button type="submit">
            Enregistrer
        </button>

    </form>

</body>
</html>
