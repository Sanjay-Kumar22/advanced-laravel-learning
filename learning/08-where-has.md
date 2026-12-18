# whereHas() in Laravel

## Definition (English)
The `whereHas()` method in Laravel is used to retrieve parent records that have related records matching a specified condition.

## Hindi Explanation
`whereHas()` ka use tab hota hai jab humein sirf wahi parent records chahiye jin ke related records maujood hon aur woh di hui condition match karte hon. Example: sirf woh departments jinke paas employees hain.

## Practical Example
```php
$departments = Department::whereHas('employees')->get();
```

## Example with a Condition
Sirf un departments ko fetch karna jinke employees ki salary 30000 se zyada hai:
```php
$departments = Department::whereHas('employees', function ($query) {
    $query->where('salary', '>', 30000);
})->get();
```

## Important Points
- `whereHas()` relationship ke basis par parent records filter karta hai.
- Closure ke andar related records par condition laga sakte hain.
- `whereHas()` related records ko automatically eager load nahi karta; uske liye `with()` use hota hai.

## Interview Answer
`whereHas()` is an Eloquent method used to filter parent records based on the existence of related records that match a given condition.

## Difference
| Method | Purpose |
|---|---|
| `has('employees')` | Departments jinke paas related employees hain |
| `whereHas('employees', ...)` | Related employees par condition laga kar departments filter karna |
| `with('employees')` | Departments ke saath related employee records load karna |
