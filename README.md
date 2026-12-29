# dcit201-assignment2-php--22464700-2
a. 
Twum Caleb Samuel
22464700


b.https://github.com/STC-63/dcit201-assignment2-php--22464700-.git 

c. Encapsulation -  php q1-encapsulation/index.php
 
 Inheritance - 
  php q2-inheritance/index.php

  Polymorphism -
   php q3-polymorphism/index.php

Abstraction - 
php q4-abstraction/index.php


d.outputs


 Encapsulation - 
 Add DCIT 201: true
Add DCIT 203: true
Add MATH 223: true
Score above 100: false
Duplicate course: false
Bad course code: false
Courses: 3
Average: 73.67
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: C
DCIT 205 grade: N/A
Caught: Name cannot be empty
Caught: Student ID must be exactly 8 digits
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId

Inheritance- 
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-12-01
Electric Kettle (EL-001) - GHS 150.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2,000.00 | Warranty: 24 months | Storage: 128 GB
Rice expired: false
Milk expired: true
After discount: Galaxy A15 (PH-001) - GHS 1,800.00 | Warranty: 24 months | Storage: 128 GB
Is a Product: true
Parent: ElectronicItem
Grandparent: Product


Polymorphism -
Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0

Abstraction -
Name,Student ID,Score
Ama Mensah,22464701,85
Kofi Boateng,22464702,72
Esi Owusu,22464703,64
Records: 3 | Generated on 2026-12-29

# Lab Scores

| Name | Student ID | Score |
| --- | --- | --- |
| Ama Mensah | 22464701 | 85 |
| Kofi Boateng | 22464702 | 72 |
| Esi Owusu | 22464703 | 64 |

Records: 3 | Generated on 2026-12-29

Saved: C:\Users\twums\Desktop\dcit201-assignment2-php--22464700-\q4-abstraction/output/lab-scores.csv
Saved: C:\Users\twums\Desktop\dcit201-assignment2-php--22464700-\q4-abstraction/output/lab-scores.md
Caught: Cannot instantiate abstract class ReportExporter

e.
## Question 1: Encapsulation

### private and readonly
private controls where a property can be used: only code inside the class can
read or change it. readonly controls how often it can be set: it is given a
value once, inside the class, and cannot be changed after that.

### Why $studentId is public readonly
Other code needs to read the student ID, so it is public. It must never change
once the record is created, so it is readonly.

### Why $scores is private
Scores change when courses are added, so the array cannot be readonly. It is
private so that scores can only be added through addScore(), which checks the
course code, the score range and duplicates.


## Question 2: Inheritance

### $this->name and $this->sku
SmartPhone can use $this->name because it is protected in Product, so child
classes can access it, even two levels down. It cannot use $this->sku because
$sku is private, so only code inside Product can access it. SmartPhone can
still read the SKU by calling getSku().

### Overriding getSku() in FoodItem

```
(php q2-inheritance/index.php
PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\twums\Desktop\dcit201-assignment2-php--22464700-\q2-inheritance\FoodItem.php on line 28
Stack trace:
#0 C:\Users\twums\Desktop\dcit201-assignment2-php--22464700-\q2-inheritance\index.php(6): require_once()
#1 {main}

Fatal error: Cannot override final method Product::getSku() in C:\Users\twums\Desktop\dcit201-assignment2-php--22464700-\q2-inheritance\FoodItem.php on line 28
Stack trace:
#0 C:\Users\twums\Desktop\dcit201-assignment2-php--22464700-\q2-inheritance\index.php(6): require_once()
#1 {main})
```

PHP rejects this because getSku() is declared final in Product. A final method
cannot be overridden by any child class.
## Question 3: Polymorphism

### How checkout() gives different results
checkout() accepts any PaymentMethod and calls getName() and getFee(). PHP
runs the version belonging to the actual object, so each one returns its own
name and fee, although the code in checkout() never changes.

### Adding a gift voucher
I would add a new class, GiftVoucher, that implements PaymentMethod and writes
getName() and getFee(). I would then create a GiftVoucher object where I want
to use it. I would not need to change checkout(), the interface or the other
payment classes.

## Question 4: Abstraction

### Why export() is final but formatHeader() and formatRow() are abstract
export() is final because every report follows the same steps: header, rows,
footer. No subclass should change that order. formatHeader() and formatRow()
are abstract because each format writes them differently, so every exporter
must supply its own.

### Interface, abstract class and trait
The Exportable interface says what an exporter can do: export data and give a
file extension. saveReport() depends only on this.

The ReportExporter abstract class holds what the exporters share: the title,
date, footer and export steps. It cannot be instantiated.

The Timestampable trait is reusable code, stamp(), that any class can include,
even one that is not a report exporter.