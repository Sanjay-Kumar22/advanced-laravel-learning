# N+1 Query Problem in Laravel

## Definition (English)
The N+1 Query Problem occurs when an application executes one query to retrieve the main records and then executes an additional query for each record to retrieve its related data. This can negatively impact application performance.

## Hindi Explanation
Maan lo 50 employees fetch karne ke liye ek query chalti hai. Phir loop mein har employee ka department access karne par har employee ke liye extra query chal sakti hai. Total 1 + 50 = 51 queries ho sakti hain.

## Practical Example – Problem
```php
$employees = Employee::all();

foreach ($employees as $employee) {
    echo $employee->department->name;
}
```

## Query Count Example
| Operation | Queries |
|---|---:|
| Fetch employees | 1 |
| Fetch each employee's department (50 employees) | 50 |
| Total | 51 |

Actual query count relation data aur loaded relationships par depend kar sakta hai.

## Solution
Use eager loading when related data is needed:
```php
$employees = Employee::with('department')->get();
```

## Interview Answer
The N+1 Query Problem occurs when Laravel executes one query to retrieve the main records and then executes additional queries for each related record. This can negatively impact application performance. We can avoid it using eager loading.
