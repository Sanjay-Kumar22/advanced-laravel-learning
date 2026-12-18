# Lazy Loading in Laravel

## Definition (English)
Lazy Loading means retrieving related data only when it is accessed. It can sometimes lead to the N+1 Query Problem when used inside loops.

## Hindi Explanation
Lazy Loading mein Laravel related data tab fetch karta hai jab hum relationship ko access karte hain. Agar loop mein har employee ka department access kiya aur relation pehle load nahi hai, toh extra queries execute ho sakti hain.

## Practical Example
```php
$employees = Employee::all();

foreach ($employees as $employee) {
    echo $employee->department->name;
}
```

`Employee::all()` employees fetch karta hai. `$employee->department` access karne par Laravel us employee ka department load karta hai.

## Important Points
- Related data access hone par load hota hai.
- Agar relationship access hi na ho, toh uski query ki zaroorat nahi padti.
- Loop mein use karne par N+1 Query Problem ho sakti hai.

## Interview Answer
Lazy Loading in Laravel means retrieving related records only when they are accessed. Laravel executes a separate query when the relationship is accessed. If used inside a loop, it can cause the N+1 Query Problem.
