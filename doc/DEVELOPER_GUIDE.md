# 🛠️ Developer Guide - Keystone Course Booking Platform

This guide provides comprehensive information for developers working on the Keystone educational course booking platform. It covers development workflow, coding standards, architecture patterns, and best practices.

## 📋 Table of Contents

1. [Development Environment Setup](#development-environment-setup)
2. [Project Architecture](#project-architecture)
3. [Coding Standards & Conventions](#coding-standards--conventions)
4. [Authentication & Authorization](#authentication--authorization)
5. [Database & Models](#database--models)
6. [API Development](#api-development)
7. [Validation Patterns](#validation-patterns)
8. [Testing Guidelines](#testing-guidelines)
9. [Deployment Workflow](#deployment-workflow)
10. [Troubleshooting](#troubleshooting)

## 🚀 Development Environment Setup

### Prerequisites
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL/PostgreSQL
- Git

### Initial Setup
```bash
# Clone the repository
git clone <repository-url>
cd vo_keystone

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
php artisan migrate
php artisan db:seed

# Publish Spatie Permission migrations (if needed)
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# Build assets
npm run dev

# Start development server
php artisan serve
```

## 🏗️ Project Architecture

### Directory Structure
```
app/
├── Http/
│   ├── Controllers/          # Controllers organized by role
│   │   ├── Admin/           # Admin-specific controllers (32 controllers)
│   │   ├── Api/             # API controllers
│   │   ├── Auth/            # Authentication controllers
│   │   ├── Public/          # Public-facing controllers
│   │   └── Controller.php   # Base controller
│   ├── Middleware/          # Custom middleware
│   │   └── RoleMiddleware.php
│   └── Requests/            # Form Request classes (47 request classes)
│       └── Admin/           # Admin validation requests
├── Models/                  # Eloquent models (23 models)
├── Providers/               # Service providers
├── Repositories/            # Repository pattern implementation
│   └── Admin/              # Admin repositories with contracts (22 repositories)
├── Services/                # Business logic services
│   ├── Admin/              # Admin services (15 services)
│   ├── Public/             # Public services (2 services)
│   └── [Additional services] # Activity logging, click tracking, etc.
└── Traits/                  # Reusable traits
    └── HasPermissions.php   # Custom permission trait

routes/
├── admin/                   # Admin routes (9 route files)
├── vendor/                  # Vendor routes
├── customer/                # Customer routes
├── public/                  # Public routes
├── auth/                    # Authentication routes
├── api.php                  # API routes
└── web.php                  # Web routes

database/
├── migrations/              # Database schema (39 migrations)
├── seeders/                # Data seeders (30 seeders)
└── factories/              # Model factories (20 factories)
```

### Architecture Patterns

The project follows a **Repository-Service-Controller** pattern:

#### Controller → Service → Repository Pattern
```php
// Example: Admin/CourseController.php
class CourseController extends Controller
{
    protected CourseService $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    public function index(Request $request)
    {
        return $this->courseService->getAllCourses($request->all());
    }

    public function store(CourseStoreRequest $request)
    {
        return $this->courseService->createCourse($request->validated());
    }
}
```

#### Service Layer
```php
// Example: Services/Admin/CourseService.php
class CourseService
{
    protected CourseRepository $courseRepository;

    public function __construct(CourseRepository $courseRepository)
    {
        $this->courseRepository = $courseRepository;
    }

    public function getAllCourses(array $filters)
    {
        return $this->courseRepository->getFilteredCourses($filters);
    }
}
```

#### Repository Layer
```php
// Example: Repositories/Admin/CourseRepository.php
class CourseRepository
{
    public function getFilteredCourses(array $filters)
    {
        $query = Course::with(['vendor', 'categories', 'tags']);
        
        // Apply filters
        if (isset($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('course_name_en', 'like', "%{$filters['search']}%")
                  ->orWhere('course_name_tc', 'like', "%{$filters['search']}%");
            });
        }
        
        return $query->paginate(15);
    }
}
```

## 📝 Coding Standards & Conventions

### Naming Conventions

#### Controllers
- **Pattern**: `{Role}{Entity}Controller`
- **Examples**: `AdminCourseController`, `VendorBookingController`
- **Location**: `app/Http/Controllers/{Role}/`

#### Form Requests
- **Pattern**: `{Entity}{Action}Request`
- **Examples**: `CourseStoreRequest`, `CourseUpdateRequest`
- **Location**: `app/Http/Requests/Admin/{Entity}/`

#### Services
- **Pattern**: `{Entity}Service`
- **Examples**: `CourseService`, `UserService`
- **Location**: `app/Services/Admin/`

#### Repositories
- **Pattern**: `{Entity}Repository`
- **Examples**: `CourseRepository`, `UserRepository`
- **Location**: `app/Repositories/Admin/`

### Code Organization

#### Controller Structure
```php
class CourseController extends Controller
{
    protected CourseService $courseService;

    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }

    // 1. Index method (listing with filters)
    public function index(Request $request) { }
    
    // 2. Show method (single resource)
    public function show($id) { }
    
    // 3. Store method (create new)
    public function store(CourseStoreRequest $request) { }
    
    // 4. Update method
    public function update(CourseUpdateRequest $request, $id) { }
    
    // 5. Destroy method
    public function destroy($id) { }
}
```

#### Validation Approach
Use **Form Request classes** for validation instead of inline validation:

```php
// app/Http/Requests/Admin/Courses/CourseStoreRequest.php
class CourseStoreRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'course_name_en' => 'required|string|max:255',
            'course_name_tc' => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_tc' => 'required|string',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
        ];
    }
}
```

## 🔐 Authentication & Authorization

### Authentication System
- **Framework**: Laravel 12
- **Primary**: Laravel Sanctum for API authentication
- **Guards**: Web (session) and Sanctum (API)
- **Multi-role**: Admin, Vendor, Customer
- **Permission System**: Spatie Laravel Permission + Custom HasPermissions trait

### Role-Based Access Control

#### Spatie Laravel Permission Integration
```php
// User model uses Spatie traits
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Traits\HasPermissions;

class User extends Authenticatable
{
    use HasRoles, HasPermissions;
    use App\Traits\HasPermissions; // Custom trait for additional methods
}
```

#### Custom Role Middleware
```php
// app/Http/Middleware/RoleMiddleware.php
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            return redirect()->route('customer.login');
        }

        if (Auth::user()->role !== $role) {
            abort(403, 'User does not have the right roles.');
        }

        return $next($request);
    }
}
```

#### Route Protection
```php
// routes/admin/index.php
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::resource('courses', CourseController::class);
});
```

#### Permission Checking
```php
// Using custom HasPermissions trait
if ($user->hasPermission('manage_courses')) {
    // Allow action
}

// Using Spatie methods
if ($user->can('manage_courses')) {
    // Allow action
}
```

### User Status Validation
```php
// AuthController login method
$user = User::where('email', $credentials['email'])
    ->where('role', $role)
    ->where('account_status', 'active')
    ->where('is_blacklisted', false)
    ->first();

// Vendor approval check
if ($role === 'vendor' && $user->vendor_approval_status !== 'approved') {
    return response()->json([
        'success' => false,
        'message' => 'Your vendor account is pending approval',
    ], 403);
}
```

## 🗄️ Database & Models

### Model Conventions

#### Current Models (23 total)
- **Core Models**: User, Course, Order, OrderItem, Booking, Review, Payment, Wishlist
- **Content Models**: BlogPost, Category, Tag, Popup, ContactUsSubmission
- **E-commerce Models**: Discount, Coupon, CourseImage, CourseLocation, CourseTimeslot
- **System Models**: ActivityLog, ClickTracking, UserLoginSession, BusinessHour

#### Fillable Fields
```php
protected $fillable = [
    'course_name_en',
    'course_name_tc',
    'description_en',
    'description_tc',
    'price',
    'active_status',
];
```

#### Casting
```php
protected function casts(): array
{
    return [
        'active_status' => 'boolean',
        'is_approved' => 'boolean',
        'start_date' => 'datetime',
        'expiration_date' => 'datetime', // Note: uses 'expiration_date' not 'end_date'
    ];
}
```

#### Relationships
```php
// One-to-Many
public function courses(): HasMany
{
    return $this->hasMany(Course::class, 'vendor_id');
}

// Many-to-Many
public function categories(): BelongsToMany
{
    return $this->belongsToMany(Category::class);
}

// Belongs To
public function vendor(): BelongsTo
{
    return $this->belongsTo(User::class, 'vendor_id');
}

// New Activity Logging
public function activityLogs(): HasMany
{
    return $this->hasMany(ActivityLog::class);
}

// Click Tracking
public function clickTrackings(): HasMany
{
    return $this->hasMany(ClickTracking::class);
}
```

### Database Schema Patterns

#### Multilingual Content
```php
// Courses table structure
$table->string('course_name_en');
$table->string('course_name_tc');
$table->text('description_en');
$table->text('description_tc');
$table->text('why_choose_us_en')->nullable();
$table->text('why_choose_us_tc')->nullable();
```

#### Discount System
```php
// Discounts table
$table->enum('type', ['percentage', 'fixed']);
$table->decimal('value', 10, 2);
$table->date('start_date');
$table->date('expiration_date'); // Note: not 'end_date'
```

#### New System Features
```php
// Activity Logging
$table->string('action');
$table->text('description')->nullable();
$table->json('properties')->nullable();

// Click Tracking
$table->string('element_type');
$table->string('element_id');
$table->json('metadata')->nullable();

// User Login Sessions
$table->string('session_id');
$table->timestamp('last_activity');
$table->json('user_agent')->nullable();

// Business Hours
$table->string('day_of_week');
$table->time('open_time');
$table->time('close_time');
$table->boolean('is_closed')->default(false);

// Timeslot Groups
$table->string('name');
$table->text('description')->nullable();
$table->integer('max_sessions')->default(1);
```

### Query Patterns

#### Eager Loading
```php
$courses = Course::with(['vendor', 'categories', 'tags', 'discount'])
    ->latest()
    ->paginate(15);
```

#### Complex Filtering with Discounts
```php
$courses = Course::with(['discount', 'courseLocations', 'courseTimeslots'])
    ->leftJoin('discounts', function ($join) use ($currentDateTime) {
        $join->on('courses.discount_id', '=', 'discounts.id')
            ->where('discounts.start_date', '<=', $currentDateTime)
            ->where('discounts.expiration_date', '>=', $currentDateTime);
    })
    ->where('courses.active_status', '=', 1)
    ->select(
        'courses.*',
        DB::raw('CASE WHEN discounts.type = "percentage" THEN courses.price * (1 - discounts.value / 100) WHEN discounts.type = "fixed" THEN courses.price - discounts.value ELSE courses.price END as discounted_price')
    )
    ->get();
```

## 🔌 API Development

### API Structure
- **Base URL**: `/api`
- **Authentication**: Bearer token (Sanctum)
- **Response Format**: JSON
- **Pagination**: Laravel's built-in pagination
- **Collections**: Available in `auth_collection.json` and `collection.json`

### Response Patterns

#### Success Response
```php
return response()->json([
    'success' => true,
    'data' => $data,
    'message' => 'Operation successful'
], 200);
```

#### Error Response
```php
return response()->json([
    'success' => false,
    'message' => 'Validation failed',
    'errors' => $validator->errors(),
], 422);
```

#### Pagination Response
```php
$courses = Course::paginate(15);
return response()->json($courses);
```

### API Endpoints Organization

#### Authentication Routes
```php
// routes/auth/auth.php
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [RegisterController::class, 'registerCustomer']);
Route::post('/vendor-register', [RegisterController::class, 'registerVendor']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
});
```

## ✅ Validation Patterns

### Form Request Classes
The project uses **Form Request classes** extensively for validation:

```php
// Example: CourseStoreRequest
class CourseStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'course_name_en' => 'required|string|max:255',
            'course_name_tc' => 'required|string|max:255',
            'description_en' => 'required|string',
            'description_tc' => 'required|string',
            'price' => 'required|numeric|min:0',
            'vendor_id' => 'required|exists:users,id',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'difficulty_level' => 'required|in:beginner,intermediate,advanced',
        ];
    }

    public function messages(): array
    {
        return [
            'course_name_en.required' => 'English course name is required',
            'course_name_tc.required' => 'Chinese course name is required',
        ];
    }
}
```

### Validation Categories by Feature

#### Multilingual Content Validation
```php
'course_name_en' => 'required|string|max:255',
'course_name_tc' => 'required|string|max:255',
'description_en' => 'required|string',
'description_tc' => 'required|string',
```

#### Relationship Validation
```php
'vendor_id' => 'required|exists:users,id',
'categories' => 'required|array|min:1',
'categories.*' => 'exists:categories,id',
'discount_id' => 'nullable|exists:discounts,id',
```

#### Enum Validation
```php
'difficulty_level' => 'required|in:beginner,intermediate,advanced',
'account_status' => 'required|in:active,inactive,pending',
'role' => 'required|in:admin,vendor,customer',
```

## 🧪 Testing Guidelines

### Factory Usage
```php
// CourseFactory.php
public function definition(): array
{
    return [
        'vendor_id' => User::factory()->vendor(),
        'course_name_en' => fake()->sentence(3),
        'course_name_tc' => fake()->sentence(3),
        'description_en' => fake()->paragraph(),
        'description_tc' => fake()->paragraph(),
        'price' => fake()->randomFloat(2, 50, 1000),
        'active_status' => fake()->boolean(80),
    ];
}
```

### Test Structure
```bash
php artisan test
```

### Model Factories
- Located in `database/factories/`
- Follow naming convention: `{Model}Factory.php`
- Use relationships for related models
- 20 factories available covering all models
- Includes new factories: ActivityLogFactory, UserLoginSessionFactory

## 🚀 Deployment Workflow

### Environment Configuration
```bash
# Production environment
cp .env.example .env.production

# Configure database, mail, and other services
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan permission:cache-reset
```

### Asset Building
```bash
# Production build
npm run build

# Development build
npm run dev
```

### Database Migration
```bash
# Run migrations
php artisan migrate --force

# Seed data (if needed)
php artisan db:seed --force

# Seed permissions specifically
php artisan db:seed --class=RolesAndPermissionsSeeder --force
```

## 🔧 Troubleshooting

### Common Issues

#### 1. Column Not Found Errors
**Problem**: SQL error "Column not found: 1054 Unknown column 'end_date'"

**Solution**: Check database schema vs. model usage
```php
// Wrong: Using 'end_date' column
Discount::where('end_date', '>=', now())->get()

// Correct: Using actual column name
Discount::where('expiration_date', '>=', now())->get()
```

#### 2. Ambiguous Column Errors
**Problem**: "Column 'start_date' in where clause is ambiguous"

**Solution**: Qualify column names with table prefixes
```php
// Wrong: Ambiguous column reference
->where('start_date', '>=', $currentDateTime)

// Correct: Qualified column reference
->where('courses.start_date', '>=', $currentDateTime)
```

#### 3. Permission System Issues
**Problem**: Spatie Permission not working with custom trait

**Solution**: Ensure both systems are properly configured
```php
// User model should use both
use Spatie\Permission\Traits\HasRoles;
use Spatie\Permission\Traits\HasPermissions;
use App\Traits\HasPermissions as CustomHasPermissions;

class User extends Authenticatable
{
    use HasRoles, HasPermissions, CustomHasPermissions;
}
```

#### 4. Role Middleware Issues
**Problem**: 403 errors with role-based access

**Solution**: Ensure user has correct role and middleware is properly registered
```php
// Check user role in database
// Verify middleware registration in bootstrap/app.php
$middleware->alias([
    'role' => \App\Http\Middleware\RoleMiddleware::class,
]);
```

### Debug Commands
```bash
# Clear all caches
php artisan optimize:clear

# Check routes
php artisan route:list

# Check configuration
php artisan config:show

# Database status
php artisan migrate:status

# Permission cache
php artisan permission:cache-reset
```

## 📚 Additional Resources

### Documentation
- [Laravel 12 Documentation](https://laravel.com/docs)
- [Laravel Sanctum](https://laravel.com/docs/sanctum)
- [Spatie Laravel Permission](https://spatie.be/docs/laravel-permission)
- [Tailwind CSS 4.0](https://tailwindcss.com/docs)

### Development Tools
- **API Testing**: Use `auth_collection.json` and `collection.json` with Postman/Insomnia
- **Database**: Laravel Tinker for quick queries
- **Debugging**: Laravel Telescope (if installed)

### Code Quality
- Follow PSR-12 coding standards
- Use meaningful variable and method names
- Write descriptive comments for complex logic
- Follow Repository-Service-Controller pattern
- Use Form Request classes for validation
- Use dependency injection where appropriate

---

## 🤝 Contributing

When contributing to this project:

1. **Follow the established patterns** shown in this guide
2. **Use Form Request classes** for validation
3. **Follow Repository-Service-Controller** architecture
4. **Write tests** for new functionality
5. **Update documentation** when adding new features
6. **Use meaningful commit messages**
7. **Follow the role-based architecture**

For questions or clarifications, refer to the existing codebase patterns or consult with the development team.

## 🔄 Recent Updates

- **Laravel 12**: Updated to latest Laravel version
- **Spatie Permission**: Integrated with custom permission system
- **Form Requests**: 47 comprehensive validation classes implemented
- **Repository Pattern**: Full repository layer with 22 repositories and contracts
- **Service Layer**: 15 admin services plus additional system services
- **Activity Logging**: Comprehensive user action tracking system
- **Click Tracking**: User interaction analytics and monitoring
- **User Sessions**: Advanced session management and tracking
- **Business Hours**: Course-specific business hours management
- **Slack Integration**: Real-time notifications and alerts
- **API Collections**: Updated Postman collections available
