# DCIT201 – Assignment 2
## Object-Oriented Programming Principles in PHP

**Name:** Michael Gyamena

**Student ID:** 22446709

**GitHub Repository:** https://github.com/Mickey-flex/dcit201-assignment2-php-22446709.git

## How to Run Each Question
Each question is stored in its own folder. To run a question:

1. Open the corresponding question folder in PhpStorm.
2. Open its `index.php` file.
3. Click the green Run arrow at the top-right corner of PhpStorm.
4. Select `index.php` if PhpStorm asks which configuration to run.
5. View the program output in the Run window at the bottom of PhpStorm.

Repeat these steps for each question.


### Question 1 – Encapsulation

**Program Output**

```text
STUDENT RECORD
==============
Student ID: 22446709
Student Name: Michael Gyamena

ADDING SCORES
=============
MATH 121: bool(true)
STAT 221: bool(true)
DCIT 201: bool(true)

Invalid score (105): bool(false)
Duplicate course: bool(false)
Invalid course code: bool(false)

COURSE RESULTS
==============
MATH 121: 85.5 - Grade: A
STAT 221: 76 - Grade: B+
DCIT 201: 68.5 - Grade: C+
Missing course grade: N/A

SUMMARY
=======
Number of courses: 3
Average score: 76.67
Updated name: Michael K. Gyamena

Testing empty name:
Caught exception: Name cannot be empty

Testing invalid student ID:
Caught exception: Student ID must be 8 characters long
```

**Difference between `private` and `readonly`:**

- `private` controls accessibility. A private property can only be accessed directly from within the class where it is declared.
- `readonly` controls modification. A readonly property can be initialized once and cannot be reassigned afterward.

**Why is `$studentId` public and readonly while `$scores` is private?**

The `$studentId` property is public so that it can be accessed directly from outside the class. It is readonly because a student's ID should not change after the object has been created.

The `$scores` property is private to prevent external code from accessing or modifying the scores directly. This ensures that scores can only be added and managed through the class methods, which perform validation before storing them.


### Question 2 – Inheritance

**Program Output**

```text
CAMPUS SHOP PRODUCTS
===================

PRODUCT SUMMARIES
-----------------
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expiry Date: 2025-10-15
Gari (FD-002) - GHS 25.00 - Expiry Date: 2035-06-20
HP Laptop (EL-001) - GHS 4,500.00 - Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3,000.00 - Warranty: 12 months - Storage: 256GB

FOOD EXPIRY CHECK
-----------------
Jasmine Rice expired: Yes
Gari expired: No

SMARTPHONE DISCOUNT
-------------------
Before discount:
Samsung Galaxy (SP-001) - GHS 3,000.00 - Warranty: 12 months - Storage: 256GB
After 10% discount:
Samsung Galaxy (SP-001) - GHS 2,700.00 - Warranty: 12 months - Storage: 256GB

INHERITANCE CHECK
-----------------
Is SmartPhone a Product? bool(true)
Is SmartPhone an ElectronicItem? bool(true)
SmartPhone parent class: ElectronicItem

Process finished with exit code 0
```


**1. Why can SmartPhone use `$this->name` but not `$this->sku`?**

SmartPhone can access `$this->name` because the property is declared as `protected` in the parent `Product` class. Protected properties can be accessed within the class and its child classes.

However, SmartPhone cannot directly access `$this->sku` because it is declared as `private` in the Product class. Private properties can only be accessed directly within the class where they are declared. To access the SKU from a child class, the public `getSku()` method must be used.

**2. Testing the overriding of `getSku()` in FoodItem**

I temporarily added the following method inside the `FoodItem` class:

```php
public function getSku(): string
{
    return 'NEW-SKU';
}
```

When I ran the file, PHP produced this error:

```text
Fatal error: Cannot override final method Product::getSku()
Stack trace:
#0 {main}
Process finished with exit code 255
```

**Explanation:**

The error occurred because `getSku()` was declared as a `final` public method in the parent `Product` class. In PHP, a final method cannot be overridden by a child class. This prevents subclasses such as FoodItem from changing the implementation of the inherited method.



### Question 3 – Polymorphism


**Program Output**

```text id="n3g5kd"
ONLINE CHECKOUT
===============

Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL PAYMENT FEES
------------------
GHS 10.50

INVALID MOBILE MONEY TEST
-------------------------
Error: Phone number must be 10 digits starting with 0

Process finished with exit code 0
```

**1. How does `checkout()` give a different result for each object although its code never changes?**

The `checkout()` function accepts any object that implements the `PaymentMethod` interface. Each payment class has its own implementation of the `getName()` and `getFee()` methods.

When `checkout()` calls these methods, PHP automatically uses the implementations belonging to the object passed to it. For example, MobileMoney charges a 1% fee, CardPayment charges 2.5%, CashPayment charges no fee, and BankTransfer charges a flat fee of GHS 3.50.

This is an example of polymorphism because the same function can work with different objects and produce different results without changing its code.

**2. What would you need to add to support a new payment type such as a gift voucher?**

I would create a new class called `GiftVoucher` that implements the `PaymentMethod` interface. The class would provide its own `getName()` and `getFee()` methods based on the gift voucher's payment rules.

**3. What would you not need to change?**

I would not need to change the existing `checkout()` function or the other payment classes. The new `GiftVoucher` class would work with the checkout function as long as it implements the required interface methods.


### Question 4 – Abstraction

**Program Output**

```text
CSV REPORT
==========
Student,Mathematics,English,Science
"Kojo","85","78","90"
"Ama","92","88","84"
"Kofi","75","80","79"
Total records: 3
Generated on 2026-12-27

MARKDOWN REPORT
===============
# Laboratory Student Scores

| Student | Mathematics | English | Science |
| --- | --- | --- | --- |
| Kojo | 85 | 78 | 90 |
| Ama | 92 | 88 | 84 |
| Kofi | 75 | 80 | 79 |
Total records: 3
Generated on 2026-12-27

SAVING REPORTS
==============
CSV file saved to: q4-abstraction/output/lab_scores.csv
Markdown file saved to: q4-abstraction/output/lab_scores.md

ABSTRACT CLASS TEST
===================
Caught error: Cannot instantiate abstract class ReportExporter

Process finished with exit code 0
```

**1. Why is `export()` final while `formatHeader()` and `formatRow()` are abstract?**

The `export()` method is declared final to prevent child classes from overriding the main export process. This ensures that every exporter follows the same steps when generating a report, including formatting the header, processing the records and generating the output.

On the other hand, `formatHeader()` and `formatRow()` are abstract because different exporters need to format their reports differently. For example, CsvExporter formats records as comma-separated values, while MarkdownExporter formats them as a Markdown table. The child classes must provide their own implementations of these methods.

**2. Compare the roles of the interface, abstract class and trait in your solution.**

- **Interface (`Exportable`):** Defines the `export()` method that every class implementing it must provide. It establishes a common requirement for exportable classes.

- **Abstract class (`ReportExporter`):** Provides shared functionality for the exporters. It implements the common export process, handles saving reports and declares abstract formatting methods that child classes must implement. It cannot be instantiated directly.

- **Trait (`Timestampable`):** Provides the reusable `getTimestamp()` method. It allows the `ReportExporter` class to include the report generation date and time without having to write that method again.


## AI Tool Usage Statement

I did use an AI tool. I used it to help me understand how to write the syntax of a README and also to correct errors that i made and had difficulties locating it.
