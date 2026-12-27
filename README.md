# DCIT201 – Assignment 2
## Object-Oriented Programming Principles in PHP

**Name:** Michael Gyamena

**Student ID:** 22446709



### Question 1 – Encapsulation

**Difference between `private` and `readonly`:**

- `private` controls accessibility. A private property can only be accessed directly from within the class where it is declared.
- `readonly` controls modification. A readonly property can be initialized once and cannot be reassigned afterward.

**Why is `$studentId` public and readonly while `$scores` is private?**

The `$studentId` property is public so that it can be accessed directly from outside the class. It is readonly because a student's ID should not change after the object has been created.

The `$scores` property is private to prevent external code from accessing or modifying the scores directly. This ensures that scores can only be added and managed through the class methods, which perform validation before storing them.


### Question 2 – Inheritance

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

**1. How does `checkout()` give a different result for each object although its code never changes?**

The `checkout()` function accepts any object that implements the `PaymentMethod` interface. Each payment class has its own implementation of the `getName()` and `getFee()` methods.

When `checkout()` calls these methods, PHP automatically uses the implementations belonging to the object passed to it. For example, MobileMoney charges a 1% fee, CardPayment charges 2.5%, CashPayment charges no fee, and BankTransfer charges a flat fee of GHS 3.50.

This is an example of polymorphism because the same function can work with different objects and produce different results without changing its code.

**2. What would you need to add to support a new payment type such as a gift voucher?**

I would create a new class called `GiftVoucher` that implements the `PaymentMethod` interface. The class would provide its own `getName()` and `getFee()` methods based on the gift voucher's payment rules.

**3. What would you not need to change?**

I would not need to change the existing `checkout()` function or the other payment classes. The new `GiftVoucher` class would work with the checkout function as long as it implements the required interface methods.
