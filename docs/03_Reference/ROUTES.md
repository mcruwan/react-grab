# Routes Reference

> Complete API endpoint listing organized by domain.

---

## Authentication

| Method | Route | Controller@Method | Middleware |
|--------|-------|-------------------|------------|
| GET | `/login` | `AuthController@showLogin` | guest |
| POST | `/login` | `AuthController@login` | guest |
| POST | `/logout` | `AuthController@logout` | auth |

---

## Dashboard

| Method | Route | Controller@Method | Middleware |
|--------|-------|-------------------|------------|
| GET | `/dashboard` | `DashboardController@index` | auth |

---

## Universities

### CRUD Operations

| Method | Route | Controller@Method | Middleware |
|--------|-------|-------------------|------------|
| GET | `/universities` | `UniversityController@index` | auth |
| GET | `/universities/create` | `UniversityController@create` | auth |
| POST | `/universities` | `UniversityController@store` | auth |
| GET | `/universities/{id}` | `UniversityController@show` | auth |
| GET | `/universities/{id}/edit` | `UniversityController@edit` | auth |
| PUT | `/universities/{id}` | `UniversityController@update` | auth |
| DELETE | `/universities/{id}` | `UniversityController@destroy` | auth, super_admin |

### Additional Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/universities/{id}/quick-view` | AJAX modal view |
| GET | `/universities/{id}/edit/rankings` | Rankings edit tab |
| GET | `/universities/{id}/edit/metadata` | Metadata edit tab |
| POST | `/universities/{id}/restore` | Restore soft-deleted |
| POST | `/universities/ai-lookup` | AI data enrichment |
| POST | `/universities/ai-lookup-qs` | AI QS ranking lookup |
| GET | `/universities-export` | Export to CSV |

### Duplicates

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/universities-duplicates` | Duplicates management |
| POST | `/universities-duplicates/find` | Find duplicates |
| POST | `/universities-merge` | Merge duplicates (super_admin) |

### Import

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/universities-import` | Import hub |
| GET | `/universities-import/csv` | CSV import form |
| POST | `/universities-import/csv/preview` | Preview CSV |
| POST | `/universities-import/csv/confirm` | Confirm import |
| GET | `/universities-import/csv/template` | Download template |
| GET | `/universities-import/text` | Text import form |
| POST | `/universities-import/text/preview` | Preview text |
| POST | `/universities-import/text/confirm` | Confirm text import |
| GET | `/universities-import/ai` | AI import form |
| POST | `/universities-import/ai/preview` | Preview AI search |
| POST | `/universities-import/ai/confirm` | Confirm AI import |

### Rankings

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/universities/{id}/rankings` | List rankings |
| GET | `/universities/{id}/rankings/analytics` | Analytics |
| GET | `/universities/{id}/rankings/create` | Create form |
| POST | `/universities/{id}/rankings` | Store ranking |
| GET | `/universities/{id}/rankings/{ranking}/edit` | Edit form |
| PUT | `/universities/{id}/rankings/{ranking}` | Update ranking |
| DELETE | `/universities/{id}/rankings/{ranking}` | Delete ranking |

---

## Academics

### CRUD Operations

| Method | Route | Controller@Method | Middleware |
|--------|-------|-------------------|------------|
| GET | `/academics` | `AcademicController@index` | auth |
| GET | `/academics/create` | `AcademicController@create` | auth |
| POST | `/academics` | `AcademicController@store` | auth |
| GET | `/academics/{id}` | `AcademicController@show` | auth |
| GET | `/academics/{id}/edit` | `AcademicController@edit` | auth |
| PUT | `/academics/{id}` | `AcademicController@update` | auth |
| DELETE | `/academics/{id}` | `AcademicController@destroy` | auth |

### Additional Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/academics/{id}/quick-view` | AJAX modal |
| GET | `/academics/{id}/edit/metadata` | Metadata tab |
| GET | `/academics/{id}/participation` | Survey history |
| POST | `/academics/{id}/restore` | Restore deleted |
| GET | `/academics-duplicates` | Find duplicates |
| POST | `/academics/generate-ai` | AI generation |
| DELETE | `/academics/{id}/discard-ai` | Discard AI profile |
| GET | `/academics/{id}/analyze-profile` | Analyze quality |
| POST | `/academics/{id}/complete-with-ai` | Complete with AI |

### Emails

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/academics/{id}/emails` | List emails |
| POST | `/academics/{id}/emails` | Add email |
| PUT | `/academics/{id}/emails/{email}` | Update email |
| DELETE | `/academics/{id}/emails/{email}` | Delete email |
| POST | `/academics/{id}/emails/{email}/set-primary` | Set primary |
| POST | `/academics/{id}/emails/{email}/verify` | Mark verified |

---

## Employers

### CRUD Operations

| Method | Route | Controller@Method | Middleware |
|--------|-------|-------------------|------------|
| GET | `/employers` | `EmployerController@index` | auth |
| GET | `/employers/create` | `EmployerController@create` | auth |
| POST | `/employers` | `EmployerController@store` | auth |
| GET | `/employers/{id}` | `EmployerController@show` | auth |
| GET | `/employers/{id}/edit` | `EmployerController@edit` | auth |
| PUT | `/employers/{id}` | `EmployerController@update` | auth |
| DELETE | `/employers/{id}` | `EmployerController@destroy` | auth |
| GET | `/employers/{id}/confirm-delete` | Delete confirmation |

---

## Employer Contacts

### CRUD Operations

| Method | Route | Controller@Method | Middleware |
|--------|-------|-------------------|------------|
| GET | `/employer-contacts` | `EmployerContactController@index` | auth |
| GET | `/employer-contacts/create` | `EmployerContactController@create` | auth |
| POST | `/employer-contacts` | `EmployerContactController@store` | auth |
| GET | `/employer-contacts/{id}` | `EmployerContactController@show` | auth |
| GET | `/employer-contacts/{id}/edit` | `EmployerContactController@edit` | auth |
| PUT | `/employer-contacts/{id}` | `EmployerContactController@update` | auth |
| DELETE | `/employer-contacts/{id}` | `EmployerContactController@destroy` | auth |

### Additional Routes

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/employer-contacts/{id}/quick-view` | AJAX modal |
| GET | `/employer-contacts/{id}/participation` | Survey history |
| GET | `/employer-contacts/{id}/emails` | List emails |
| POST | `/employer-contacts/{id}/emails` | Add email |

---

## QS Surveys

### CRUD Operations

| Method | Route | Controller@Method | Middleware |
|--------|-------|-------------------|------------|
| GET | `/qs-surveys` | `QsSurveyController@index` | auth |
| GET | `/qs-surveys/create` | `QsSurveyController@create` | auth |
| POST | `/qs-surveys` | `QsSurveyController@store` | auth |
| GET | `/qs-surveys/{id}` | `QsSurveyController@show` | auth |
| GET | `/qs-surveys/{id}/edit` | `QsSurveyController@edit` | auth |
| PUT | `/qs-surveys/{id}` | `QsSurveyController@update` | auth |
| DELETE | `/qs-surveys/{id}` | `QsSurveyController@destroy` | auth, super_admin |

### Participants

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/qs-surveys/{id}/participants` | List participants |
| GET | `/qs-surveys/{id}/participants/add-academics` | Add academics form |
| POST | `/qs-surveys/{id}/participants/store-academics` | Store academics |
| GET | `/qs-surveys/{id}/participants/add-employers` | Add employers form |
| POST | `/qs-surveys/{id}/participants/store-employers` | Store employers |
| DELETE | `/qs-surveys/{id}/participants/{p}` | Remove participant |
| PATCH | `/qs-surveys/{id}/participants/{p}` | Update participant |

### Survey URLs

| Method | Route | Purpose |
|--------|-------|---------|
| POST | `/qs-surveys/{id}/participants/{p}/urls` | Add URL |
| PATCH | `/qs-surveys/{id}/participants/{p}/urls/{url}` | Update URL |
| DELETE | `/qs-surveys/{id}/participants/{p}/urls/{url}` | Delete URL |

### Academic Survey Wizard

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/qs-surveys/academic/{academic}/start` | Start survey |
| POST | `/qs-surveys/academic/{academic}/start-with-ip` | Start with IP |
| GET | `/qs-surveys/academic/{academic}/page/{page}` | Wizard page |
| POST | `/qs-surveys/academic/{academic}/save-voting` | Save voting |
| POST | `/qs-surveys/academic/{academic}/complete` | Complete survey |

### Employer Survey Wizard

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/qs-surveys/employer/{contact}/start` | Start survey |
| GET | `/qs-surveys/employer/{contact}/page/{page}` | Wizard page |
| POST | `/qs-surveys/employer/{contact}/save` | Save page |
| POST | `/qs-surveys/employer/{contact}/complete` | Complete survey |

### Analytics

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/qs-surveys/{id}/analytics/email-statistics` | Email stats |
| GET | `/qs-surveys/{id}/analytics/universities` | University analytics |

### Plan Management

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/qs-surveys/{id}/plan` | Show plan |
| POST | `/qs-surveys/{id}/plan/initialize` | Create plan |
| GET | `/qs-surveys/{id}/plan/edit` | Edit form |
| PUT | `/qs-surveys/{id}/plan` | Update plan |
| DELETE | `/qs-surveys/{id}/plan` | Delete plan |
| PATCH | `/qs-surveys/{id}/plan/notes` | Update notes |
| GET | `/qs-surveys/{id}/plan/countries` | List countries |
| POST | `/qs-surveys/{id}/plan/countries` | Add country |
| PATCH | `/qs-surveys/{id}/plan/countries/{c}` | Update country |
| DELETE | `/qs-surveys/{id}/plan/countries/{c}` | Remove country |
| GET | `/qs-surveys/{id}/plan/universities` | List universities |
| POST | `/qs-surveys/{id}/plan/universities` | Add university |
| DELETE | `/qs-surveys/{id}/plan/universities/{u}` | Remove university |
| GET | `/qs-surveys/{id}/plan/progress` | Progress dashboard |

---

## Settings (Super Admin Only)

All routes require `super_admin` middleware.

### Main Settings

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/settings` | Settings dashboard |
| GET | `/settings/api` | API settings |
| POST | `/settings/api` | Save API settings |

### Options Management

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/settings/options/{type}` | List options |
| POST | `/settings/options/{type}` | Create option |
| PUT | `/settings/options/{type}/{id}` | Update option |
| DELETE | `/settings/options/{type}/{id}` | Delete option |

### Names Database

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/settings/names` | List names |
| POST | `/settings/names/import` | Import CSV |
| POST | `/settings/names/generate` | Generate with AI |
| DELETE | `/settings/names/{id}` | Delete name |

### AI Prompts

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/settings/ai-prompts` | List prompts |
| GET | `/settings/ai-prompts/{id}` | View prompt |
| GET | `/settings/ai-prompts/{id}/edit` | Edit form |
| PUT | `/settings/ai-prompts/{id}` | Update prompt |
| POST | `/settings/ai-prompts/{id}/rollback` | Rollback version |

### Spotlight

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/settings/spotlight` | List spotlights |
| GET | `/settings/spotlight/create` | Create form |
| POST | `/settings/spotlight` | Store spotlight |
| GET | `/settings/spotlight/{id}` | View details |
| GET | `/settings/spotlight/{id}/edit` | Edit form |
| PUT | `/settings/spotlight/{id}` | Update |
| DELETE | `/settings/spotlight/{id}` | Delete |
| GET | `/settings/spotlight/api/live-stats` | Live stats |

### Maintenance

| Method | Route | Purpose |
|--------|-------|---------|
| POST | `/settings/database-backup` | Create backup |
| POST | `/settings/clear-cache` | Clear caches |

---

## User Management (Super Admin Only)

| Method | Route | Controller@Method | Middleware |
|--------|-------|-------------------|------------|
| GET | `/users` | `UserController@index` | auth, super_admin |
| GET | `/users/create` | `UserController@create` | auth, super_admin |
| POST | `/users` | `UserController@store` | auth, super_admin |
| GET | `/users/{id}/edit` | `UserController@edit` | auth, super_admin |
| PUT | `/users/{id}` | `UserController@update` | auth, super_admin |
| DELETE | `/users/{id}` | `UserController@destroy` | auth, super_admin |
| POST | `/users/{id}/reset-password` | `UserController@resetPassword` | auth, super_admin |

---

## API Routes (AJAX)

All require `auth` middleware.

| Method | Route | Purpose |
|--------|-------|---------|
| GET | `/api/universities/search` | University search |
| GET | `/api/universities/instant-search` | Instant search |
| GET | `/api/employers/search` | Employer search |
| GET | `/api/employer-contacts/search` | Contact search |

---

## Route Files

| File | Purpose |
|------|---------|
| `routes/web.php` | All web routes (~400 routes) |
| `routes/console.php` | Console commands |
