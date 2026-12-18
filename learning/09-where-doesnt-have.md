# whereDoesntHave() in Laravel

## Definition (English)
The `whereDoesntHave()` method in Laravel is used to retrieve parent records that do not have any related records matching the specified relationship or condition.

## Hindi Explanation
`whereDoesntHave()` un parent records ko fetch karta hai jinke paas specified relationship ke matching related records nahi hote. Example: aise departments jinmein koi employee nahi hai.

## Practical Example
```php
$departments = Department::whereDoesntHave('employees')->get();
```

## Example with a Condition
Aise departments fetch karna jinke paas 30000 se zyada salary wala koi employee nahi hai:
```php
$departments = Department::whereDoesntHave('employees', function ($query) {
    $query->where('salary', '>', 30000);
})->get();
```

## Important Points
- `whereDoesntHave()` relationship ke basis par parent records filter karta hai.
- Ye un parents ko return karta hai jinke related records specified condition match nahi karte.
- Ye `whereHas()` ke opposite use case ke liye hai.

## Interview Answer
`whereDoesntHave()` is an Eloquent method used to retrieve parent records that do not have any related records associated with a specified relationship.

## Difference
| Method | Purpose |
|---|---|
| `whereHas('employees')` | Departments jinke paas employees hain |
| `whereDoesntHave('employees')` | Departments jinke paas employees nahi hain |
