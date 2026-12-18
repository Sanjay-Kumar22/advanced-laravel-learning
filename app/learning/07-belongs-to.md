# belongsTo() Relationship in Laravel

## Definition (English)
The `belongsTo()` relationship defines the inverse side of a one-to-many relationship, where a model belongs to a parent model.

## Hindi Explanation
`belongsTo()` child model mein use hota hai. Jab child table mein foreign key parent table ko refer karti hai, tab child model parent ke saath `belongsTo()` relationship define karta hai. Example: har Employee ek Department se belong karta hai.

## Practical Example – Employee Model
```php
use Illuminate\Database\Eloquent\Relations\BelongsTo;

public function department(): BelongsTo
{
    return $this->belongsTo(Department::class);
}
```

## Usage
```php
$employee = Employee::find(1);
$department = $employee->department;
```

## Important Points
- Child model mein relationship define hota hai.
- Is example mein foreign key `employees` table ka `department_id` hai.
- `belongsTo()` parent record retrieve karne mein help karta hai.

## Interview Answer
The `belongsTo()` relationship defines the inverse side of a one-to-many relationship. For example, an employee belongs to one department.
