# hasMany() Relationship in Laravel

## Definition (English)
The `hasMany()` relationship defines a one-to-many relationship, where one model can have multiple related records.

## Hindi Explanation
`hasMany()` tab use hota hai jab ek parent record ke multiple child records ho sakte hain. Example: ek Department mein multiple Employees ho sakte hain.

## Practical Example – Department Model
```php
use Illuminate\Database\Eloquent\Relations\HasMany;

public function employees(): HasMany
{
    return $this->hasMany(Employee::class);
}
```

## Usage
```php
$department = Department::find(1);
$employees = $department->employees;
```

## Important Points
- Parent model mein relationship define hota hai.
- Is example mein foreign key `employees` table mein `department_id` hai.
- Relationship method ka naam `employees` rakha gaya hai.

## Interview Answer
The `hasMany()` relationship defines a one-to-many relationship in Laravel. For example, one department can have many employees.
