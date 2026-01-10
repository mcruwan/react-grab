# Code Patterns

> Common code patterns used throughout SS Data with examples.

---

## Controller Patterns

### 1. Index with Persistent Filters

List pages maintain filter state in session, allowing users to navigate away and return to their filtered view.

```php
// app/Http/Controllers/UniversityController.php

public function index(Request $request)
{
    $sessionPrefix = 'universities_index_';
    $filterKeys = ['search', 'country', 'status', 'data_completeness', 'sort', 'direction', 'per_page'];

    // Reset filters if requested
    if ($request->has('clear_filters')) {
        foreach ($filterKeys as $key) {
            session()->forget($sessionPrefix . $key);
        }
        return redirect()->route('universities.index');
    }

    // Sync session and request
    foreach ($filterKeys as $key) {
        if ($request->query->has($key)) {
            $value = $request->query($key);
            if ($value === '' || $value === null) {
                session()->forget($sessionPrefix . $key);
            } else {
                session([$sessionPrefix . $key => $value]);
            }
        } elseif (session()->has($sessionPrefix . $key)) {
            $request->query->set($key, session($sessionPrefix . $key));
        }
    }
    session()->save();

    // Build query with filters
    $query = University::query();
    
    if ($search = $request->query('search')) {
        $query->search($search);
    }
    // ... more filters

    return view('universities.index', [
        'universities' => $query->paginate($request->query('per_page', 25)),
    ]);
}
```

### 2. Store with Validation

Standard create pattern with validation and redirect.

```php
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'country' => 'required|string',
        'status' => 'required|in:active,inactive',
    ]);

    $university = University::create($validated);

    return redirect()
        ->route('universities.show', $university)
        ->with('success', 'University created successfully.');
}
```

### 3. Update with Change Detection

Update pattern that only saves if data changed.

```php
public function update(Request $request, University $university)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'country' => 'required|string',
    ]);

    $university->fill($validated);
    
    if ($university->isDirty()) {
        $university->save();
        return redirect()->back()->with('success', 'University updated.');
    }

    return redirect()->back()->with('info', 'No changes detected.');
}
```

### 4. Destroy with Soft Delete Check

Delete pattern that handles both soft and permanent deletion.

```php
public function destroy(Request $request, University $university)
{
    // Prevent deletion if has related records
    if ($university->academics()->exists()) {
        return redirect()->back()
            ->with('error', 'Cannot delete university with academics.');
    }

    $university->delete(); // Soft delete

    return redirect()
        ->route('universities.index')
        ->with('success', 'University deleted.');
}
```

---

## Model Patterns

### 1. Fillable and Casts

Always define `$fillable` for mass assignment and `$casts` for type conversion.

```php
class Academic extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'given_name',
        'family_name',
        'university_id',
        'job_classification',
        'years_in_academia',
        'broad_subject_categories', // JSON field
        'research',
    ];

    protected $casts = [
        'years_in_academia' => 'integer',
        'broad_subject_categories' => 'array', // Auto JSON encode/decode
        'research' => 'boolean',
        'last_contacted_date' => 'date',
    ];
}
```

### 2. Relationships

Define relationships with return types.

```php
class University extends Model
{
    // One-to-Many
    public function academics(): HasMany
    {
        return $this->hasMany(Academic::class);
    }

    // One-to-Many with different key
    public function rankings(): HasMany
    {
        return $this->hasMany(UniversityRanking::class);
    }

    // Many-to-Many with pivot
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'university_subjects')
                    ->withTimestamps();
    }

    // Polymorphic
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }
}
```

### 3. Query Scopes

Reusable query constraints defined as scope methods.

```php
class University extends Model
{
    // Simple scope
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope with parameter
    public function scopeByCountry($query, $country)
    {
        if ($country) {
            return $query->where('country', $country);
        }
        return $query;
    }

    // Complex search scope
    public function scopeSearch($query, $search)
    {
        if ($search) {
            return $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }
        return $query;
    }

    // Multi-value scope
    public function scopeByDataCompleteness($query, $levels)
    {
        if (empty($levels)) {
            return $query;
        }
        return $query->whereIn('data_completeness', (array) $levels);
    }
}

// Usage
University::active()->byCountry('US')->search('Harvard')->get();
```

### 4. Accessors

Computed properties accessed as attributes.

```php
class Academic extends Model
{
    // Full name accessor
    public function getFullNameAttribute(): string
    {
        return trim("{$this->given_name} {$this->family_name}");
    }

    // Primary email accessor with logic
    public function getPrimaryEmailAttribute(): ?string
    {
        $verifiedEmail = $this->emails()
            ->where('status', 'active')
            ->whereNotNull('verified_at')
            ->first();
            
        return $verifiedEmail?->email 
            ?? $this->emails()->where('status', 'active')->first()?->email;
    }
}

// Usage
$academic->full_name; // "John Smith"
$academic->primary_email; // "john@example.com"
```

### 5. Boot Method for Auto-Calculations

Automatically calculate fields on save.

```php
class University extends Model
{
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($university) {
            $university->data_completeness = $university->calculateDataCompleteness();
        });
    }

    public function calculateDataCompleteness(): string
    {
        $hasCountry = !empty($this->country);
        $basicFields = collect(['city', 'website_url', 'type'])
            ->filter(fn($f) => !empty($this->$f))->count();

        if ($hasCountry && $basicFields >= 3) return 'complete';
        if ($hasCountry && $basicFields >= 1) return 'basic';
        return 'minimal';
    }
}
```

---

## Service Patterns

### 1. Constructor Injection

Inject dependencies via constructor.

```php
class QsSurveyController extends Controller
{
    public function __construct(
        protected OptionsService $optionsService,
        protected SpotlightService $spotlightService,
        protected AiPromptService $aiPromptService
    ) {}

    public function create()
    {
        return view('qs-surveys.create', [
            'countries' => $this->optionsService->getCountries(),
        ]);
    }
}
```

### 2. Cached Service Methods

Cache expensive operations with TTL.

```php
class OptionsService
{
    protected int $cacheTTL = 86400; // 24 hours

    public function getCountries(): array
    {
        return Cache::remember('options.countries', $this->cacheTTL, function() {
            return Country::active()->ordered()->pluck('name', 'slug')->toArray();
        });
    }

    public static function clearCache(): void
    {
        Cache::forget('options.countries');
        // ... clear other caches
    }
}
```

### 3. Transaction Wrapper

Wrap multi-step operations in transactions.

```php
class SpotlightService
{
    public function logExposure(SpotlightUniversity $spotlight, Model $participant, string $shownAs): void
    {
        DB::transaction(function () use ($spotlight, $participant, $shownAs) {
            SpotlightExposureLog::create([
                'spotlight_university_id' => $spotlight->id,
                'participant_type' => get_class($participant),
                'participant_id' => $participant->id,
                'shown_as' => $shownAs,
            ]);
            
            $spotlight->incrementExposure();
        });
    }
}
```

---

## Observer Patterns

### 1. Activity Logging Observer

Log all CRUD operations automatically.

```php
// app/Observers/UniversityObserver.php

class UniversityObserver
{
    public function created(University $university): void
    {
        $this->logActivity($university, 'created', null, $university->getAttributes());
        $this->clearCache();
    }

    public function updated(University $university): void
    {
        $this->logActivity($university, 'updated', 
            $university->getOriginal(), 
            $university->getChanges()
        );
        $this->clearCache();
    }

    public function deleted(University $university): void
    {
        $this->logActivity($university, 'deleted', $university->getAttributes(), null);
        $this->clearCache();
    }

    protected function logActivity(University $university, string $action, ?array $old, ?array $new): void
    {
        ActivityLog::create([
            'user_id' => Auth::id(),
            'subject_type' => get_class($university),
            'subject_id' => $university->id,
            'action' => $action,
            'old_values' => $old,
            'new_values' => $new,
            'ip_address' => request()->ip(),
        ]);
    }

    protected function clearCache(): void
    {
        Cache::forget('university_countries');
    }
}
```

### 2. Register Observers

Register in `AppServiceProvider::boot()`.

```php
// app/Providers/AppServiceProvider.php

public function boot(): void
{
    University::observe(UniversityObserver::class);
    Academic::observe(AcademicObserver::class);
    Employer::observe(EmployerObserver::class);
    EmployerContact::observe(EmployerContactObserver::class);
}
```

---

## Option Model Pattern

### 1. OptionModel Trait

Shared behavior for all dropdown option models.

```php
// app/Traits/OptionModel.php

trait OptionModel
{
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public static function getOptions(): array
    {
        return static::active()
            ->ordered()
            ->pluck('name', static::hasSlug() ? 'slug' : 'code')
            ->toArray();
    }

    protected static function hasSlug(): bool
    {
        return in_array('slug', (new static)->getFillable());
    }
}
```

### 2. Option Model Implementation

```php
// app/Models/Country.php

class Country extends Model
{
    use OptionModel, SoftDeletes;

    protected $fillable = ['code', 'name', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];
}

// Usage
Country::getOptions(); // ['us' => 'United States', 'gb' => 'United Kingdom', ...]
```

---

## View Patterns

### 1. Alpine.js Data Component

Interactive components with Alpine.js.

```blade
<div x-data="{
    search: '{{ request('search') }}',
    loading: false,
    results: [],
    
    async performSearch() {
        this.loading = true;
        try {
            const response = await fetch(`/api/universities/search?q=${this.search}`);
            this.results = await response.json();
        } finally {
            this.loading = false;
        }
    }
}">
    <input type="text" x-model="search" @input.debounce.300ms="performSearch()">
    
    <div x-show="loading">Loading...</div>
    
    <ul>
        <template x-for="result in results" :key="result.id">
            <li x-text="result.name"></li>
        </template>
    </ul>
</div>
```

### 2. Form with CSRF

All forms include CSRF token.

```blade
<form action="{{ route('universities.store') }}" method="POST">
    @csrf
    
    <input type="text" name="name" value="{{ old('name') }}" 
           class="@error('name') border-red-500 @enderror">
    @error('name')
        <p class="text-red-500 text-sm">{{ $message }}</p>
    @enderror
    
    <button type="submit">Create</button>
</form>
```

### 3. Flash Messages

Display session flash messages.

```blade
{{-- In layout --}}
@if(session('success'))
    <div class="bg-green-100 text-green-800 p-4 rounded">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-100 text-red-800 p-4 rounded">
        {{ session('error') }}
    </div>
@endif
```

---

## Helper Functions

### 1. Global Options Helper

Access options anywhere without service injection.

```php
// app/helpers.php

if (!function_exists('academic_options')) {
    function academic_options(?string $key = null, mixed $default = null): mixed
    {
        $service = app(OptionsService::class);
        $options = $service->getAllOptions();

        if ($key === null) {
            return $options;
        }

        return data_get($options, $key, $default);
    }
}

// Usage
$countries = academic_options('countries');
$specificCountry = academic_options('countries.us', 'Unknown');
```

---

## API Response Patterns

### 1. JSON Success Response

```php
return response()->json([
    'success' => true,
    'data' => $university,
    'message' => 'University created successfully.',
]);
```

### 2. JSON Error Response

```php
return response()->json([
    'success' => false,
    'error' => 'University not found.',
], 404);
```

### 3. Paginated Response

```php
return response()->json([
    'success' => true,
    'data' => $universities->items(),
    'meta' => [
        'current_page' => $universities->currentPage(),
        'last_page' => $universities->lastPage(),
        'per_page' => $universities->perPage(),
        'total' => $universities->total(),
    ],
]);
```

---

## Related Documentation

- **[Architecture](./ARCHITECTURE.md)** - System architecture overview
- **[Guidelines](./GUIDELINES.md)** - Coding standards and conventions
- **[Security](./SECURITY.md)** - Authentication and authorization patterns
