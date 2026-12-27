# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

- **Name:** Edward Twumasi
- **Student ID:** 22491724
- **Repository:** https://github.com/Edfrvr/dcit201-assignment2-php-22491724

## How to run

PHP 8.1 or newer is needed. From the top folder of the repository, run:

```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

You can also open a question's folder and run `php index.php`. Question 4 saves its two files in `q4-abstraction/output`.

## Question 1: Encapsulation

### Output

```text
Student ID: 12345678
Name: Ama Mensah
Average with no scores: 0
New name: Ama Owusu Mensah

Adding valid scores
bool(true)
bool(true)
bool(true)
bool(true)

Score above 100
bool(false)
Score below 0
bool(false)
Duplicate course
bool(false)
Badly formatted course code
bool(false)

Score for DCIT 201: 85
Number of courses: 4
Average: 66.63

Grades
DCIT 201: A
DCIT 203: B+
MATH 223: C
STAT 221: F
DCIT 999: N/A

Errors
Invalid ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Private scores: Cannot access private property StudentRecord::$scores
Readonly ID: Cannot modify readonly property StudentRecord::$studentId
```

`bool(true)` means the score was added and `bool(false)` means it was rejected.

### Answer

`private` controls who can access a property: only code inside the class can read or change it. `readonly` controls how often a property can be set: once it has a value, nothing can change it, not even code inside the class.

`$studentId` is public and readonly because other code needs to read the ID, but it must never change. `$scores` is private because every score has to pass the checks in `addScore()`. If it were public, any code could store a score of 500 or overwrite a course. It is not readonly because scores are still added after the record is created.

## Question 2: Inheritance

### Output

```text
Summaries
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.50, expires 2026-12-01
Electric Kettle (EL-001) - GHS 180.00, warranty 12 months
Samsung Galaxy A16 (SP-001) - GHS 2,500.00, warranty 24 months, storage 128GB

Inherited methods
Phone SKU: SP-001
Phone price: 2500

Expired on 2026-12-27?
Rice: bool(false)
Milk: bool(true)

Phone after a 10% discount
Samsung Galaxy A16 (SP-001) - GHS 2,250.00, warranty 24 months, storage 128GB

Discount above 100
Rejected: Discount must be between 0 and 100.

Is the phone a Product?
SmartPhone object instanceof Product: bool(true)
Kettle instanceof SmartPhone: bool(false)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answer

`SmartPhone` can use `$this->name` because `$name` is `protected`, so subclasses can access it. `$sku` is `private`, so only code inside `Product` can use it. `SmartPhone` has to call the public method `getSku()` instead.

Overriding `getSku()` in `FoodItem` gives this error (folder path shortened):

```text
Fatal error: Cannot override final method Product::getSku() in FoodItem.php on line 29
```

`getSku()` is `final` in `Product`, so no subclass is allowed to replace it. This means every product returns its real stock code. The override was removed afterwards so that the program runs.

## Question 3: Polymorphism

### Output

```text
Checkout
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid mobile money numbers
Too short: Phone number must be 10 digits starting with 0.
Does not start with 0: Phone number must be 10 digits starting with 0.
```

### Answer

`checkout()` accepts any object that implements `PaymentMethod`, so it knows the object has `getName()` and `getFee()`. It calls those two methods, and PHP runs the version that belongs to the object it was given. For GHS 200, `MobileMoney` returns a fee of 2.00 and `CardPayment` returns 5.00, although the code in `checkout()` is the same.

To support a gift voucher, I would add a new class, `GiftVoucher`, that implements `PaymentMethod` with its own `getName()` and `getFee()`. I would then load it and create a voucher object in `index.php`. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### Output

```text
CSV
"Student ID","Name","Lab Score"
"10000001","Mensah, Ama","85"
"10000002","Boateng, Kofi","72.5"
"10000003","Owusu, Yaw","64"

Number of records: 3. Generated on 2026-12-27

Markdown
# DCIT 201 Lab Scores

| Student ID | Name | Lab Score |
| --- | --- | --- |
| 10000001 | Mensah, Ama | 85 |
| 10000002 | Boateng, Kofi | 72.5 |
| 10000003 | Owusu, Yaw | 64 |

Number of records: 3. Generated on 2026-12-27

Saved files
output/lab-scores.csv
output/lab-scores.md

Errors
Abstract class: Cannot instantiate abstract class ReportExporter
No rows: There are no rows to export.
```

### Answer

`export()` is `final` because the order of the steps (header, rows, footer) must be the same for every report, so no subclass can change it. `formatHeader()` and `formatRow()` are `abstract` because each format writes them differently, so every subclass must provide its own version.

- **Interface:** `Exportable` says what an exporter must be able to do and gives it a type, so `saveReport()` can accept any exporter.
- **Abstract class:** `ReportExporter` holds the shared code and data (the title, the date, `export()` and the footer) and leaves the formatting to its subclasses.
- **Trait:** `Timestampable` supplies the `stamp()` method, which any class can reuse, but it does not give the class a type.

## Use of AI tools

I used an AI tool, it helped and explain different ways i can write a piece of code efficiently and easily ,and it helped me make this README.
