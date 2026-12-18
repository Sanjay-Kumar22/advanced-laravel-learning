# Eager Loading in Laravel

## Definition (English)
Eager Loading is a technique in Laravel used to retrieve related records along with the main records using the `with()` method. It helps reduce database queries and prevents the N+1 Query Problem.

## Hindi Explanation
Eager Loading mein hum Laravel ko pehle hi bata dete hain ki main records ke saath related data bhi load karna hai. Isse loop ke andar har record ke liye alag relationship query chalane ki zaroorat nahi padti.

## Practical Example
```php
$employees = Employee::with('department')->get();

foreach ($employees as $employee) {
    echo $employee->name;
    echo $employee->department->name;
}
```

## How It Works
Typical case mein Laravel:
1. Employees fetch karne ke liye query chalata hai.
2. Un employees ke matching departments fetch karne ke liye query chalata hai.

Isliye 50 employees ke case mein bhi aam taur par 2 queries hoti hain, 51 nahi.

## Important Points
- Eager Loading ke liye `with()` use hota hai.
- Related data pehle load hota hai.
- N+1 Query Problem avoid karne mein help karta hai.

## Interview Answer
Eager Loading is a technique in Laravel used to retrieve related records along with the main records using the `with()` method. It helps reduce database queries and prevents the N+1 Query Problem.


What is the difference between Lazy Loading and Eager Loading in Laravel? 
⇒  Lazy Loading retrieves related records only when they are accessed. Laravel executes a separate query to fetch the related records.
Eager Loading retrieves the main records along with their related records in advance using the with() method.
Eager Loading helps reduce database queries and prevents the N+1 Query Problem.
