# dcit201-assignment2-php--22464700-2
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