<label>
    Nom :
    <input
        type="text"
        name="name"
        value="{{ old('name', $asset->name ?? '') }}"
    >
</label>

<br>

<label>
    Type :

    <select name="type">

        @foreach(App\Enums\AssetType::cases() as $type)

            <option
                value="{{ $type->value }}"
                {{ old('type', isset($asset) ? $asset->type->value : '') == $type->value ? 'selected' : '' }}
            >
                {{ $type->label() }}
            </option>

        @endforeach

    </select>

</label>

<br>

<label>
    Marque :
    <input
        type="text"
        name="brand"
        value="{{ old('brand', $asset->brand ?? '') }}"
    >
</label>

<br>

<label>
    Modèle :
    <input
        type="text"
        name="model"
        value="{{ old('model', $asset->model ?? '') }}"
    >
</label>

<br>

<label>
    Numéro de série :
    <input
        type="text"
        name="serial_number"
        value="{{ old('serial_number', $asset->serial_number ?? '') }}"
    >
</label>

<br>

<label>
    Statut :

    <select name="status">

        @foreach(App\Enums\AssetStatus::cases() as $status)

            <option
                value="{{ $status->value }}"
                {{ old('status', isset($asset) ? $asset->status->value : '') == $status->value ? 'selected' : '' }}
            >
                {{ $status->label() }}
            </option>

        @endforeach

    </select>

</label>

<br>

<label>
    Date d'achat :

    <input
        type="date"
        name="purchase_date"
        value="{{ old('purchase_date', isset($asset) && $asset->purchase_date ? $asset->purchase_date->format('Y-m-d') : '') }}"
    >

</label>

<br>

<label>
    Prix :

    <input
        type="number"
        step="0.01"
        name="purchase_price"
        value="{{ old('purchase_price', $asset->purchase_price ?? '') }}"
    >

</label>

<br>

<label>
    Attribué à :
    <select name="user_id">
        <option value="">
            Aucun utilisateur
        </option>

        @foreach($users as $user)
            <option
                value="{{ $user->id }}"
                {{ old('user_id', $asset->user_id ?? '') == $user->id ? 'selected' : '' }}
            >
                {{ $user->name }}
            </option>
        @endforeach

    </select>
</label>

<br>

<label>
    Notes :

    <textarea name="notes">{{ old('notes', $asset->notes ?? '') }}</textarea>

</label>
