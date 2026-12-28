# DCIT 201 Assignment 2

Name: Banini Augustine Mawuli Davordzie.

Student ID: 22439290

Repository Link: [Code on Github](https://github.com/Banini-AD/dcit201-assignment2-php-22439290)

## How to Run

1. **Clone or download the projects repository and navigate to the specific questions directory:**

    ```bash
    cd dcit201-assignment2-php-22439290/question-directory
    ```

2. **Compile the Java files:**

   ```bash
   php file_name.php
   ```

   (Note: Replace `file_name.php` with the actual file name);

## Output of each question

### Question 1 (Encapsulation)

```text
ID: 10987654
Name: Chris

bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)

Average: 73
DCIT 201 Grade: A
DCIT 203 Grade: B
MATH 101 Grade: N/A

Error: Name cannot be empty.
Error: Cannot access private property StudentRecord::$scores
Error: Cannot modify readonly property StudentRecord::$studentId
```

### Question 2 (Inheritance)

```text
Fresh Milk 1L (FD-101) - GHS 35.00 | Expires: 2026-12-20
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Binatone Blender (EL-205) - GHS 450.00 | Warranty: 12 months
Samsung Galaxy A55 (EL-310) - GHS 4,800.00 | Warranty: 24 months | Storage: 128GB

Milk expired: bool(true)
Rice expired: bool(false)

Phone after 10% discount:
Samsung Galaxy A55 (EL-310) - GHS 4,320.00 | Warranty: 24 months | Storage: 128GB

Is SmartPhone an instance of Product? bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Question 3 (Polymorphism)

### Question 4 (Abstraction)

## Answers to each question

### Question 1: Encapsulation

`private` hides a property completely from the outside world, while `readonly` makes a property visible to read, but locks it from being changed after it is first set.

### Question 2: Inheritance

SmartPhone can use `$this->name` because it is protected, which shares access down the inheritance family tree, whereas `$this->sku` is private, locking it strictly inside Product.

```text
Fatal error: Cannot override final method Product::getSku() in C:\Users\hp\Downloads\Projects\Java\dcit201-assignment2-php-22439290\q2-inheritance\FoodItem.php on line 45
Stack trace:
#0 {main}
```

The `final` keyword locks a method's behavior so that no child class can rewrite or replace it.

### Question 3: Polymorphism

### Question 4: Abstraction
