# Cameo Resolution Reporting API

## Overview

This Laravel API provides a reporting endpoint that summarizes work tasks by resolution type over a specified date range.  
It is designed to be clean, efficient, and maintainable, following official documented practices.

The endpoint filters out work tasks that belong to calls with a stage of "Draft" or "Archived" and excludes tasks without a resolution type. It returns a simple JSON structure with each resolution type's ID, name, description, and task count.

---

## Tech Stack

- **Framework:** Laravel 12.53  
- **PHP Version:** 8.4  
- **Composer Version:** 2.8.9  
- **Database:** MySQL (local development via MAMP)  
- **API Testing:** Postman  
- **Testing Framework:** PHPUnit (Laravel Feature Tests)  
- **Data Generation:** Laravel Factories + Faker  

---

## Key Design Decisions

- **Controller simplicity:**  
  The controller is lean and handles only request validation, query execution, and JSON response formatting.

- **Efficient database queries:**  
  Counts are aggregated at the database level using `COUNT()` and `GROUP BY`. Joins filter out Draft/Archived calls and null resolution types efficiently. Only required fields are selected to minimize memory usage.

- **Edge cases handled:**  
  - Tasks with `null` resolution type are excluded  
  - Tasks outside the date range are ignored  
  - Draft or Archived calls are ignored  

- **Testing approach:**  
  - Feature tests use Laravel factories to generate minimal, realistic data.  
  - Edge cases like excluded calls and null resolution types are tested.  
  - Tests are isolated using `RefreshDatabase` and do not rely on seeders.  

---

## Setup Instructions

- Clone the repository and enter the project folder:  

```bash
git clone <repository-url>
cd <project-directory>
```

- Install dependencies

`composer install`

- Set up environment variables

`cp .env.example .env`

- Configure database connection in .env:

```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=8889
DB_DATABASE=cameo-reporting-test
DB_USERNAME=root
DB_PASSWORD=root
```

## Create database

### Via MAMP phpMyAdmin, or terminal:

`CREATE DATABASE `cameo-reporting-test` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`

### Run migrations and seeders

`php artisan migrate:fresh --seed`

This will create the tables and seed test data

- Resolution Types: 
Several common outcomes; 
Fix Complete – Parts Collection Required
Further Diagnosis – Internal – 3rd Party Repair
Awaiting Purchase Order from Customer
Call on Hold at Customer’s Request

- Calls: 
Mostly Active/Completed, a few Draft/Archived for testing exclusions

- Work Tasks: 
Each Call gets a WorkTask; some tasks have null resolution type to validate exclusion logic

## Start the Laravel development server

`php artisan serve`

## Access the API endpoint in Postman

Method: GET

URL:

http://127.0.0.1:8000/api/reports/work-tasks/resolutions?from=YYYY-MM-DD&to=YYYY-MM-DD

Example with date range:

GET http://127.0.0.1:8000/api/reports/work-tasks/resolutions?from=2026-01-01&to=2026-02-24

Expected response structure:

```bash
{
    "resolution_types": [
        {
            "id": 1,
            "name": "Fix Complete – Parts Collection Required",
            "description": "Parts to be collected from Site",
            "count": 10
        },
        {
            "id": 2,
            "name": "Further Diagnosis – Internal – 3rd Party Repair",
            "description": "Requires 3rd party internal repair assessment",
            "count": 16
        },
        {
            "id": 3,
            "name": "Awaiting Purchase Order from Customer",
            "description": "Awaiting Purchase Order from Customer",
            "count": 12
        },
        {
            "id": 4,
            "name": "Call on Hold at Customer’s Request",
            "description": "Customer requested temporary hold",
            "count": 5
        }
    ]
}
```

# Additional Information

### Routes

routes/api.php contains:

`Route::get('reports/work-tasks/resolutions', WorkTaskResolutionReportController::class);`

Check the routes using: `php artisan route:list`

If the route is working, the terminal should show the row:

`  GET|HEAD  api/reports/work-tasks/resolutions ..Api\Reports\WorkTaskResolutionReportController`

Endpoint follows RESTful principles and is query-parameter driven (from and to dates).

### Models

#### Call (app/Models/Call.php)

- Represents a customer or system call.

- Attributes: notes, stage (e.g., Draft, Active, Archived).

- Relationship: 

    - hasOne(WorkTask) → each call may have one associated work task.

#### WorkTask (app/Models/WorkTask.php)

- Represents a task performed in response to a call.

- Attributes: call_id, resolution_type_id, work_started_at, work_completed_at.

- Relationships:

    - belongsTo(Call)

    - belongsTo(ResolutionType)

#### ResolutionType (app/Models/ResolutionType.php)

- Represents the outcome of a work task.

- Attributes: name, description.

- Relationship: 

    - hasMany(WorkTask)

All models use mass assignment via $fillable and Laravel Factories for test and seed data generation.