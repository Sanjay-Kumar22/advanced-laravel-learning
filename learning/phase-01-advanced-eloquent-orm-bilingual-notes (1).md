# Phase 1: Advanced Eloquent ORM – Interview Notes

Har topic mein English interview definition, Hindi explanation, practical example aur important points diye gaye hain.

---

## 1. What is Eloquent ORM?

### Definition (English)

Eloquent ORM is Laravel's built-in Object Relational Mapper. It allows us to interact with database tables using PHP models instead of writing SQL queries every time.

### Hindi Explanation

Eloquent ORM Laravel ka built-in feature hai. Iski help se hum PHP Models ke through database tables ke saath kaam kar sakte hain. Humein har operation ke liye manually SQL query likhne ki zaroorat nahi hoti.

Example: `Employee` model ke through employees table se records fetch, insert, update aur delete kar sakte hain.

### Practical Example

```php
use App\Models\Employee;

// Get all employees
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

### Remember

- Model generally database table ke saath interact karta hai.
- `Employee` model conventionally `employees` table ke saath work karta hai.
- Eloquent common database operations ko expressive PHP syntax mein karne deta hai.

---

## 2. What is N+1 Query Problem?

### Definition (English)

N+1 Query Problem occurs when Laravel executes one query to retrieve the main records and then executes additional queries for each related record. This can negatively impact application performance.

### Hindi Explanation

Maan lo database mein 50 employees hain. Hum pehle ek query se saare employees fetch karte hain. Phir loop ke andar har employee ka department access karte hain. Lazy Loading ki wajah se har employee ke liye extra query chal sakti hai.

Is example mein total queries 1 + 50 = 51 ho sakti hain. Isi ko N+1 Query Problem kehte hain.

### Practical Example – Problem

```php
$employees = Employee::all();

foreach ($employees as $employee) {
    echo $employee->department->name;
}
```

### Query Count Example

| Operation | Queries |
|---|---:|
| Fetch employees | 1 |
| Fetch department for each of 50 employees | 50 |
| **Total** | **51** |

Note: Actual query count relationship data, already-loaded relations, and database conditions par depend kar sakta hai.

### Solution

Eager Loading use karo:

```php
$employees = Employee::with('department')->get();

foreach ($employees as $employee) {
    echo $employee->department->name;
}
```

---

## 3. What is Eager Loading?

### Definition (English)

Eager Loading is a technique in Laravel used to retrieve related records along with the main records using the `with()` method. It helps reduce database queries and prevents the N+1 Query Problem.

### Hindi Explanation

Eager Loading mein hum Laravel ko pehle hi bata dete hain ki main records ke saath unka related data bhi load karna hai.

Isse loop ke andar har record ke liye relationship ki separate query chalane ki zaroorat nahi padti.

### Practical Example

```php
$employees = Employee::with('department')->get();

foreach ($employees as $employee) {
    echo $employee->name;
    echo $employee->department->name;
}
```

### Difference in Query Count

Agar 50 employees same ya different departments se belong karte hain, typical eager loading mein:

1. Ek query employees fetch karti hai.
2. Ek query un employees ke matching departments fetch karti hai.

Is tarah normal case mein 2 queries hoti hain, 51 nahi.

### Remember

- Eager Loading ke liye `with()` use hota hai.
- Relationship ko pehle load kiya jata hai.
- N+1 Query Problem ko avoid karne mein help karta hai.

---

## 4. What is Lazy Loading?

### Definition (English)

Lazy Loading means retrieving related data only when it is accessed. It can sometimes lead to the N+1 Query Problem when used inside loops.

### Hindi Explanation

Lazy Loading mein Laravel related data tab fetch karta hai jab hum relationship ko access karte hain.

Agar hum loop ke andar relationship access karte hain aur relation pehle load nahi hai, toh har record ke liye separate query execute ho sakti hai.

### Practical Example

```php
$employees = Employee::all();

foreach ($employees as $employee) {
    echo $employee->department->name;
}
```

Yahan `Employee::all()` employees ko fetch karta hai. Jab `$employee->department` access hota hai, tab Laravel us employee ka department fetch karta hai.

### Remember

- Related data access karne par load hota hai.
- Zaroorat na pade toh relationship query execute nahi hoti.
- Large loops mein N+1 Query Problem ho sakti hai.

---

## 5. What is withCount()?

### Definition (English)

The `withCount()` method is used to retrieve the count of related records without loading all the related models.

### Hindi Explanation

Maan lo humein har department ke saath us department mein total employees ki count dikhani hai. Humein saare employee records load karne ki zaroorat nahi hai. `withCount()` related records ki count provide karta hai.

Laravel automatically `{relationship}_count` naam ka attribute deta hai.

### Practical Example

```php
$departments = Department::withCount('employees')->get();

foreach ($departments as $department) {
    echo $department->name;
    echo $department->employees_count;
}
```

Example output:

| Department | employees_count |
|---|---:|
| IT | 2 |
| HR | 5 |

### Required Relationship

`Department.php` model:

```php
use Illuminate\Database\Eloquent\Relations\HasMany;

public function employees(): HasMany
{
    return $this->hasMany(Employee::class);
}
```

### Remember

- `withCount()` count retrieve karta hai.
- Saare related model records ko collection ke roop mein load nahi karta.
- Attribute ka naam `employees_count` hoga, kyunki relationship ka naam `employees` hai.

---

## 6. What is the difference between Lazy Loading and Eager Loading in Laravel?

### Definition (English)

Lazy Loading retrieves related records only when they are accessed. Laravel executes a separate query to fetch the related records.

Eager Loading retrieves the main records along with their related records in advance using the `with()` method.

Eager Loading helps reduce database queries and prevents the N+1 Query Problem.

### Hindi Explanation

**Lazy Loading:** Related data tab fetch hota hai jab hum usko access karte hain. Loop mein use karne par multiple extra queries chal sakti hain.

**Eager Loading:** Related data ko main records ke saath pehle hi fetch kar liya jata hai. Iske liye `with()` method use hota hai. Isse unnecessary queries kam hoti hain.

### Practical Examples

Lazy Loading:

```php
$employees = Employee::all();

foreach ($employees as $employee) {
    echo $employee->department->name;
}
```

Eager Loading:

```php
$employees = Employee::with('department')->get();

foreach ($employees as $employee) {
    echo $employee->department->name;
}
```

### Comparison

| Lazy Loading | Eager Loading |
|---|---|
| Relationship access hone par data fetch hota hai. | Relationship data pehle fetch hota hai. |
| Relationship ke liye extra queries chal sakti hain. | Related records ko batch mein fetch karta hai. |
| Loop mein N+1 issue ho sakta hai. | N+1 issue ko prevent karne mein help karta hai. |
| Relationship access par useful ho sakta hai. | Jab pata ho related data chahiye, tab useful hai. |

---

## 7. What is hasMany()?

### Definition (English)

The `hasMany()` relationship defines a one-to-many relationship, where one model can have multiple related records.

### Hindi Explanation

`hasMany()` tab use hota hai jab ek parent record ke multiple child records ho sakte hain.

Example: Ek Department mein multiple Employees ho sakte hain.

### Practical Example – Department Model

```php
use Illuminate\Database\Eloquent\Relations\HasMany;

public function employees(): HasMany
{
    return $this->hasMany(Employee::class);
}
```

Usage:

```php
$department = Department::find(1);

$employees = $department->employees;
```

---

## 8. What is belongsTo()?

### Definition (English)

The `belongsTo()` relationship defines the inverse side of a one-to-many relationship, where a model belongs to a parent model.

### Hindi Explanation

`belongsTo()` child model mein use hota hai. Jab kisi table mein foreign key hoti hai jo parent table ko refer karti hai, tab child model parent se `belongsTo()` relationship define karta hai.

Example: Har Employee ek Department se belong karta hai. `employees` table mein `department_id` foreign key hai.

### Practical Example – Employee Model

```php
use Illuminate\Database\Eloquent\Relations\BelongsTo;

public function department(): BelongsTo
{
    return $this->belongsTo(Department::class);
}
```

Usage:

```php
$employee = Employee::find(1);

$department = $employee->department;
```

---

## Quick Revision

| Concept | Meaning |
|---|---|
| Eloquent ORM | PHP models ke through database se interact karna |
| N+1 Query Problem | Main query ke baad har related record ke liye extra query chalna |
| Eager Loading | `with()` se related data pehle load karna |
| Lazy Loading | Relationship access hone par related data load karna |
| `withCount()` | Related records ki count lena |
| `hasMany()` | One-to-many relationship |
| `belongsTo()` | Child model ka parent model se relationship |

## Practical Project Reference

Is learning project mein:

- `Department` model mein `employees()` relationship hai (`hasMany`).
- `Employee` model mein `department()` relationship hai (`belongsTo`).
- Employee listing mein lazy loading aur eager loading compare kiye ja sakte hain.
- Department listing mein `withCount('employees')` se employee count dikhaya ja sakta hai.

## Interview Practice

Har definition ko pehle English mein bolne ki practice karo. Phir Employee–Department example ke saath explain karo. Sirf definition yaad karne ke bajay code ka behaviour bhi samjho.


---

## 9. What is `whereHas()`?

### Definition (English)

The `whereHas()` method in Laravel is used to retrieve parent records that have related records matching a specified condition.

### Hindi Explanation

`whereHas()` ka use tab hota hai jab humein sirf wahi parent records chahiye jin ke related records maujood hon aur woh di hui condition ko match karte hon.

Example: Sirf wahi departments fetch karna jinmein employees hain.

### Practical Example

```php
$departments = Department::whereHas('employees')->get();
```

### Example with a Condition

Sirf un departments ko fetch karna jinke employees ki salary 30000 se zyada hai:

```php
$departments = Department::whereHas('employees', function ($query) {
    $query->where('salary', '>', 30000);
})->get();
```

### Remember

- `whereHas()` parent records ko relationship ke basis par filter karta hai.
- Relationship ka naam argument mein dete hain, jaise `employees`.
- Closure ke andar related model/table par condition laga sakte hain.
- `whereHas()` related records ko automatically result mein eager load nahi karta. Related records load karne ke liye `with()` use kar sakte hain.

### Interview Answer

"`whereHas()` is an Eloquent method used to filter parent records based on the existence of related records that match a given condition."

### Difference: `has()`, `whereHas()`, and `with()`

| Method | Purpose |
|---|---|
| `has('employees')` | Departments filter karta hai jinke related employees hain |
| `whereHas('employees', ...)` | Related employees par condition laga kar departments filter karta hai |
| `with('employees')` | Departments ke saath related employee records load karta hai |


---

## 10. What is `whereDoesntHave()`?

### Definition (English)

The `whereDoesntHave()` method in Laravel is used to retrieve parent records that do not have any related records matching the specified relationship or condition.

### Hindi Explanation

`whereDoesntHave()` ka use un parent records ko fetch karne ke liye hota hai jinke paas specified relationship ke matching related records nahi hote.

Example: Sirf un departments ko fetch karna jinmein koi employee nahi hai.

### Practical Example

```php
$departments = Department::whereDoesntHave('employees')->get();
```

### Example with a Condition

Aise departments fetch karna jinke paas 30000 se zyada salary wala koi employee nahi hai:

```php
$departments = Department::whereDoesntHave('employees', function ($query) {
    $query->where('salary', '>', 30000);
})->get();
```

### Remember

- `whereDoesntHave()` parent records ko relationship ke basis par filter karta hai.
- Ye un parent records ko return karta hai jinke related records specified condition match nahi karte.
- `whereHas()` iska opposite use case cover karta hai.

### Interview Answer

"`whereDoesntHave()` is an Eloquent method used to retrieve parent records that do not have any related records associated with a specified relationship."

### Difference: `whereHas()` vs `whereDoesntHave()`

| Method | Purpose |
|---|---|
| `whereHas('employees')` | Departments jinke paas employees hain |
| `whereDoesntHave('employees')` | Departments jinke paas employees nahi hain |
