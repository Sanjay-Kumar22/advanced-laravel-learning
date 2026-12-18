# Eloquent ORM in Laravel

## Definition (English)
Eloquent ORM is Laravel's built-in Object Relational Mapper. It allows us to interact with database tables using PHP models instead of writing SQL queries every time.

## Hindi Explanation
Eloquent ORM Laravel ka built-in feature hai. Iski help se hum PHP Models ke through database tables ke saath kaam kar sakte hain. Har operation ke liye manually SQL query likhne ki zaroorat nahi hoti.

## Practical Example
```php
use App\Models\Employee;

// Fetch all employees
$employees = Employee::all();

// Find one employee
$employee = Employee::find(1);

// Create an employee
Employee::create([
    'name' => 'Rahul',
    'email' => 'rahul@example.com',
    'salary' => 35000,
    'department_id' => 1,
]);
```

## Important Points
- Model database table ke saath interact karta hai.
- `Employee` model conventionally `employees` table se map hota hai.
- Eloquent se records create, read, update aur delete kar sakte hain.

## Interview Answer
Eloquent ORM is Laravel's built-in Object Relational Mapper that allows developers to interact with database tables using PHP models instead of writing raw SQL queries.
