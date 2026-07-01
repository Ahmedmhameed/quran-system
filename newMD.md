Since you've **already created the migration files**, you're at the beginning of the backend development process.

For a **small Laravel API project**, the best approach is to build it in layers. Each layer depends on the previous one, which is why the order matters.

---

# Laravel API Development Roadmap (Quran System)

```
Planning
    ↓
Database Design (✔ Done)
    ↓
Run Migrations
    ↓
Models & Relationships
    ↓
Factories & Seeders
    ↓
Authentication (if needed)
    ↓
API Routes
    ↓
Form Requests (Validation)
    ↓
Controllers
    ↓
Business Logic (Services)
    ↓
Resources (JSON Formatting)
    ↓
Policies / Authorization
    ↓
Testing
    ↓
Documentation
    ↓
Deployment
```

---

# Step 1 — Review the Database Design

> **Why first?**

Everything in Laravel revolves around the database.

If the tables are wrong, everything else becomes harder.

Check:

* table names
* foreign keys
* indexes
* nullable columns
* unique constraints
* timestamps

Example

```
surahs
-------
id
name
number
revelation_type

ayahs
-------
id
surah_id
number
text
page
juz
```

Ask yourself:

* Does every table have a purpose?
* Are relationships correct?
* Is data duplicated?

---

# Step 2 — Run the Migrations

```
php artisan migrate
```

Why now?

You cannot create models confidently until the database actually exists.

Laravel relationships depend on real tables.

---

# Step 3 — Create Models

```
php artisan make:model Surah
php artisan make:model Ayah
php artisan make:model Tafsir
```

Models represent your tables.

Example

```php
class Surah extends Model
{
    protected $fillable = [
        'name',
        'number',
    ];
}
```

---

# Step 4 — Define Relationships

This is one of Laravel's biggest features.

Example

```php
class Surah extends Model
{
    public function ayahs()
    {
        return $this->hasMany(Ayah::class);
    }
}
```

Ayah

```php
public function surah()
{
    return $this->belongsTo(Surah::class);
}
```

---

Why now?

Controllers will later use:

```php
Surah::with('ayahs')->get();
```

Without relationships you'd write SQL manually.

---

# Step 5 — Configure Mass Assignment

Every model should define

```php
protected $fillable = [
    ...
];
```

Why?

Allows

```php
Surah::create($request->validated());
```

instead of

```php
$surah = new Surah();

$surah->name = ...
$surah->number = ...

$surah->save();
```

---

# Step 6 — Create Factories

```
php artisan make:factory SurahFactory
```

Why?

Generate fake data.

```
100 Surahs
6000 Ayahs
```

in seconds.

Useful for:

* testing
* development
* pagination

---

# Step 7 — Create Seeders

```
php artisan make:seeder DatabaseSeeder
```

Why?

Populate your database.

Example

```php
Surah::factory(114)->create();
```

Or import the real Quran data.

---

# Step 8 — Authentication (Optional)

If the API has users

Install Sanctum.

```
composer require laravel/sanctum
```

Why before routes?

Because protected routes need authentication.

Example

```
GET /profile
POST /favorites
```

---

# Step 9 — Design the API

Before writing controllers, decide your endpoints.

Example

```
GET /surahs

GET /surahs/{id}

GET /surahs/{id}/ayahs

GET /ayahs/{id}

GET /juz/{id}

GET /pages/{id}

GET /search

POST /login

POST /register
```

Why?

Controllers should implement an already-designed API, not invent it while coding.

---

# Step 10 — Create Form Requests (Validation)

Instead of validating inside controllers

```
php artisan make:request StoreSurahRequest
```

Example

```php
public function rules()
{
    return [
        'name'=>'required|string',
        'number'=>'required|integer'
    ];
}
```

Why before controllers?

Controllers stay clean.

Instead of

```php
$request->validate([...]);
```

you simply use

```php
StoreSurahRequest $request
```

---

# Step 11 — Create Controllers

```
php artisan make:controller Api/SurahController --api
```

Now write CRUD.

Example

```php
public function index()
{
    return Surah::all();
}
```

---

Why after validation?

Controller should only:

* receive request
* call business logic
* return response

Nothing else.

---

# Step 12 — Move Business Logic to Services

Instead of

```php
public function search(...)
{
    ...
    ...
    ...
    100 lines
}
```

Create

```
app/
    Services/
        QuranService.php
```

Example

```php
class QuranService
{
    public function search($keyword)
    {
        ...
    }
}
```

Controller

```php
return $service->search(...);
```

---

Why?

Controllers stay under 30 lines.

Business logic becomes reusable.

---

# Step 13 — Use API Resources

Never return models directly.

Bad

```php
return Surah::all();
```

Good

```php
return SurahResource::collection(
    Surah::all()
);
```

Resource

```php
return [
    'id'=>$this->id,
    'name'=>$this->name,
    'ayahs_count'=>$this->ayahs_count,
];
```

Why?

You control exactly what the API returns.

---

# Step 14 — Exception Handling

Instead of

```php
abort(404);
```

Return consistent JSON.

Example

```json
{
    "success": false,
    "message": "Surah not found"
}
```

---

# Step 15 — Authorization

If users exist

Create Policies

```
php artisan make:policy
```

Example

```
Only admins can create Surahs.

Users can edit only their bookmarks.
```

---

# Step 16 — Feature Tests

Test endpoints.

Example

```
GET /surahs

should return

200 OK
```

Example

```php
$this->getJson('/api/surahs')
     ->assertStatus(200);
```

---

# Step 17 — API Documentation

Use tools like Swagger/OpenAPI or document manually.

Include:

```
GET /surahs

Response

[
   ...
]
```

Future frontend developers will thank you.

---

# Step 18 — Optimization

Add

Caching

```php
Cache::remember(...)
```

Pagination

```php
paginate(20)
```

Eager loading

```php
Surah::with('ayahs')
```

Indexes

Queue jobs if needed

---

# Step 19 — Deployment

```
php artisan config:cache

php artisan route:cache

php artisan optimize
```

Set

```
APP_ENV=production
APP_DEBUG=false
```

Deploy.

---

# Recommended Project Structure

```
app/
│
├── Models/
│
├── Http/
│   ├── Controllers/
│   ├── Requests/
│   ├── Resources/
│
├── Services/
│
├── Policies/
│
├── Exceptions/
│
├── Providers/
│
database/
│
├── migrations/
├── factories/
├── seeders/
│
routes/
│
└── api.php
```

---

# Why This Order?

The sequence follows the dependency chain of a Laravel application:

| Step                   | Why it comes here                                                     |
| ---------------------- | --------------------------------------------------------------------- |
| 1. Database design     | Everything else depends on the schema.                                |
| 2. Migrations          | Creates the actual tables models will use.                            |
| 3. Models              | Represent database tables in code.                                    |
| 4. Relationships       | Allow models to work together naturally.                              |
| 5. Fillable attributes | Enables safe mass assignment before creating records.                 |
| 6. Factories           | Generate test data based on the models.                               |
| 7. Seeders             | Populate the database for development or production.                  |
| 8. Authentication      | Defines how protected endpoints will work.                            |
| 9. API design          | Decide the contract before writing implementation.                    |
| 10. Form Requests      | Validate incoming data before business logic runs.                    |
| 11. Controllers        | Handle requests using validated data and models.                      |
| 12. Services           | Keep controllers thin by moving business rules into reusable classes. |
| 13. API Resources      | Standardize and control JSON responses.                               |
| 14. Exception handling | Ensure consistent error responses across the API.                     |
| 15. Authorization      | Enforce permissions once endpoints are functional.                    |
| 16. Testing            | Verify that all features behave correctly.                            |
| 17. Documentation      | Document the finished API for consumers.                              |
| 18. Optimization       | Improve performance after correctness is achieved.                    |
| 19. Deployment         | Publish the stable, tested application.                               |

## Suggested Milestones for Your Quran System

1. **Foundation:** Migrations, models, relationships, factories, and seeders.
2. **Core API:** Design routes, implement validation, controllers, services, and resources.
3. **Security:** Add authentication (if needed), authorization, and consistent error handling.
4. **Quality:** Write feature tests and generate API documentation.
5. **Release:** Optimize performance and deploy.

Following this progression reduces rework because each layer builds on a stable foundation, making the project easier to maintain and extend.

