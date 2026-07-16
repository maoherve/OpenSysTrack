# SysTrack — Pense-bête Laravel

## Vue globale du fonctionnement

```
Utilisateur
    ↓
Blade (vue)
    ↓
Route
    ↓
Controller
    ↓
Form Request (validation)
    ↓
Model Eloquent
    ↓
PostgreSQL
```

---

## Routes

📁 `routes/web.php`

### Rôle

Les routes définissent les URLs accessibles dans l'application et indiquent quel contrôleur doit être appelé.

### Exemple

```php
Route::resource('assets', AssetController::class);
```

Crée automatiquement les routes CRUD :

| Route | Action |
|---|---|
| GET /assets | index |
| GET /assets/create | create |
| POST /assets | store |
| GET /assets/{asset}/edit | edit |
| PUT/PATCH /assets/{asset} | update |
| DELETE /assets/{asset} | destroy |

---

## Controller

📁 `app/Http/Controllers/`

### Rôle

Le controller est le chef d'orchestre. Il reçoit une requête, appelle les bons modèles et retourne une réponse.

Exemple : `AssetController.php`

### Méthodes principales

#### `index()`

Afficher une liste.

```php
Asset::all();
```

#### `create()`

Afficher un formulaire de création.

#### `store()`

Recevoir un formulaire et créer une donnée.

```php
Asset::create($request->validated());
```

#### `edit()`

Afficher un formulaire de modification.

#### `update()`

Mettre à jour une donnée existante.

```php
$asset->update($request->validated());
```

#### `destroy()`

Supprimer une donnée.

```php
$asset->delete();
```

---

## Model Eloquent

📁 `app/Models/`

### Rôle

Le modèle représente une table de la base de données.

Exemple : `Asset.php` correspond à `assets`.

### Eloquent

Permet de manipuler la base avec PHP.

```php
Asset::all();
```

équivaut à :

```sql
SELECT * FROM assets;
```

### `$fillable`

```php
protected $fillable = [
    'name',
    'status',
];
```

**Rôle** : autorise certains champs lors d'un `Model::create()` ou `update()`. Protège contre le mass assignment.

### `casts()`

Permet de convertir automatiquement les données.

```php
protected function casts(): array
{
    return [
        'status' => AssetStatus::class,
    ];
}
```

La base contient `active` → Laravel manipule `AssetStatus::ACTIVE`.

---

## Migration

📁 `database/migrations/`

### Rôle

Les migrations définissent la structure de la base de données. Elles permettent de :
- créer des tables ;
- ajouter des colonnes ;
- modifier la structure.

### Commandes

Créer une migration :

```bash
php artisan make:migration nom
```

Appliquer :

```bash
php artisan migrate
```

Annuler :

```bash
php artisan migrate:rollback
```

### Exemple — ajout d'une relation

```php
$table->foreignId('user_id')
      ->nullable()
      ->constrained()
      ->nullOnDelete();
```

Crée dans `assets` : `id`, `name`, `user_id` avec une relation vers `users.id`.

---

## Form Request

📁 `app/Http/Requests/`

### Rôle

Contient la validation des formulaires. Permet de garder un controller propre.

**Avant :**

```
Controller
 ├ validation
 ├ traitement
 └ sauvegarde
```

**Après :**

```
Controller
   ↓
Request
   ↓
Validation
```

### Exemple

```php
class StoreAssetRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name' => 'required',
        ];
    }
}
```

Utilisation :

```php
Asset::create($request->validated());
```

---

## Enum

📁 `app/Enums/`

### Rôle

Définir une liste de valeurs autorisées.

```php
enum AssetStatus:string
{
    case ACTIVE = 'active';
    case LOST = 'lost';
}
```

Évite d'avoir `active`, `Active`, `actif`, `actif1` dans la base.

### Exemples SysTrack

**`AssetStatus`**
- active
- maintenance
- stock
- retired
- lost

**`AssetType`**
- laptop
- desktop
- server
- phone
- tablet
- network

---

## Blade

📁 `resources/views/`

### Rôle

Gérer l'affichage HTML.

### Structure SysTrack

```
resources/views/assets/
    ├── index.blade.php
    ├── create.blade.php
    ├── edit.blade.php
    └── _form.blade.php
```

#### `index.blade.php`

Liste des équipements : Nom, Type, Statut, Utilisateur, Actions.

#### `create.blade.php`

Page d'ajout.

#### `edit.blade.php`

Page de modification.

#### `_form.blade.php`

Formulaire partagé. Permet d'éviter de copier le même code entre création et modification.

### `@csrf`

```blade
@csrf
```

Ajoute un token de sécurité. Protège contre les attaques CSRF. Laravel vérifie que la requête vient bien de ton application.

---

## Relations Eloquent

### `belongsTo()`

Utilisé quand un modèle possède une clé étrangère.

Table `assets` : `id`, `name`, `user_id` → relation `Asset belongsTo User`.

```php
public function user()
{
    return $this->belongsTo(User::class);
}
```

### `hasMany()`

Relation inverse. Un utilisateur possède plusieurs équipements.

```php
public function assets()
{
    return $this->hasMany(Asset::class);
}
```

```
User
  |
  | possède plusieurs
  ↓
Assets
```

---

## Tinker

```bash
php artisan tinker
```

### Rôle

Console Laravel interactive. Permet de tester rapidement.

### Exemples

Voir les assets :

```php
Asset::all();
```

Voir un utilisateur :

```php
User::first();
```

Tester une relation :

```php
$user->assets;
```

Créer une donnée :

```php
Asset::create([
    'name' => 'Dell',
    'type' => 'laptop'
]);
```

---

## Structure actuelle SysTrack

```
app
├── Models
│   ├── Asset.php
│   └── User.php
│
├── Enums
│   ├── AssetStatus.php
│   └── AssetType.php
│
└── Http
    ├── Controllers
    │   └── AssetController.php
    │
    └── Requests
        ├── StoreAssetRequest.php
        └── UpdateAssetRequest.php

database
└── migrations

resources
└── views
    └── assets
        ├── index.blade.php
        ├── create.blade.php
        ├── edit.blade.php
        └── _form.blade.php
```

---

## Méthode pour ajouter une fonctionnalité

Toujours réfléchir dans cet ordre :

1. **La donnée existe-t-elle ?** → Migration
2. **Quel objet représente cette donnée ?** → Model
3. **Quelles valeurs sont autorisées ?** → Enum
4. **Quelles validations ?** → Form Request
5. **Quelle logique ?** → Controller
6. **Quelle interface ?** → Blade

---

## État actuel SysTrack

- ✅ Docker
- ✅ Laravel
- ✅ PostgreSQL
- ✅ Nginx
- ✅ CRUD Asset complet
- ✅ Validation avec Form Requests
- ✅ Enums AssetStatus et AssetType
- ✅ Formulaire partagé `_form.blade.php`
- ✅ Messages flash
- ✅ Relation User ↔ Asset
- ✅ Attribution d'un équipement à un utilisateur

---

## Prochaine évolution logique

Créer une vraie fiche équipement `Asset` :
- Nom
- Type
- Marque
- Numéro de série
- Statut
- Utilisateur assigné

Historique :
- création
- modification
- changement d'utilisateur
- maintenance

Cette étape permettra d'introduire :
- méthode `show()`
- historique métier
- événements Laravel
- audit des changements

---

## Ajout au dépôt

```bash
touch SysTrack_pense_bete_Laravel.md
git add SysTrack_pense_bete_Laravel.md
git commit -m "Ajout pense-bete Laravel SysTrack"
```
