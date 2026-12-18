# withCount() in Laravel

## Definition (English)
The `withCount()` method is used to retrieve the count of related records without loading all the related models.

## Hindi Explanation
Agar humein har department ke employees ki total count chahiye, toh saare employee records load karne ki zaroorat nahi. `withCount()` related records ki count provide karta hai.

## Practical Example
```php
$departments = Department::withCount('employees')->get();

foreach ($departments as $department) {
    echo $department->name;
    echo $department->employees_count;
}
```

Laravel `{relationship}_count` attribute deta hai. `employees` relationship ke liye attribute `employees_count` hoga.

## Required Relationship
In `Department.php`:
```php
use Illuminate\Database\Eloquent\Relations\HasMany;

public function employees(): HasMany
{
    return $this->hasMany(Employee::class);
}
```

## Important Points
- `withCount()` related records ki count deta hai.
- Ye related models ki full collection load karne ke liye nahi hai.
- Attribute ka naam relationship ke naam par based hota hai.

## Interview Answer
The `withCount()` method is used to retrieve the count of related records without loading all the related models.
