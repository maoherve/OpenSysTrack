<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SysTrack - Modifier un équipement</title>
</head>

<body>

<h1>Modifier un équipement</h1>

<form method="POST" action="{{ route('assets.update', $asset) }}">

    @csrf
    @method('PUT')

    <div>
        <label>Nom :</label>
        <input
            type="text"
            name="name"
            value="{{ $asset->name }}"
        >
    </div>

    <br>

    <div>
        <label>Type :</label>
        <input
            type="text"
            name="type"
            value="{{ $asset->type }}"
        >
    </div>

    <br>

    <div>
        <label>Marque :</label>
        <input
            type="text"
            name="brand"
            value="{{ $asset->brand }}"
        >
    </div>

    <br>

    <div>
        <label>Modèle :</label>
        <input
            type="text"
            name="model"
            value="{{ $asset->model }}"
        >
    </div>

    <br>

    <div>
        <label>Numéro de série :</label>
        <input
            type="text"
            name="serial_number"
            value="{{ $asset->serial_number }}"
        >
    </div>

    <br>

    <div>
        <label>Statut :</label>
        <input
            type="text"
            name="status"
            value="{{ $asset->status }}"
        >
    </div>

    <br>

    <div>
        <label>Date d'achat :</label>
        <input
            type="date"
            name="purchase_date"
            value="{{ $asset->purchase_date }}"
        >
    </div>

    <br>

    <div>
        <label>Prix d'achat :</label>
        <input
            type="number"
            step="0.01"
            name="purchase_price"
            value="{{ $asset->purchase_price }}"
        >
    </div>

    <br>

    <div>
        <label>Notes :</label>
        <textarea name="notes">{{ $asset->notes }}</textarea>
    </div>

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
