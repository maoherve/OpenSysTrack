<?php

namespace App\Http\Requests;

use App\Enums\AssetStatus;
use App\Enums\AssetType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class UpdateAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',

            'type' => [
                'required',
                new Enum(AssetType::class),
            ],

            'brand' => 'required|string|max:255',

            'model' => 'nullable|string|max:255',

            'serial_number' => [
                'required',
                'string',
                'max:255',
                'unique:assets,serial_number,' . $this->asset->id, //Si modification, on autorise l'asset à garder son propre numéro de série. Sinon Laravel dirait Le numéro de série existe déjà. Même si c'est lui-même.
            ],

            'status' => [
                'required',
                new Enum(AssetStatus::class),
            ],

            'purchase_date' => 'nullable|date',

            'purchase_price' => 'nullable|numeric',

            'user_id' => [
                'nullable',
                'exists:users,id',
            ],

            'notes' => 'nullable|string',
        ];
    }
}
