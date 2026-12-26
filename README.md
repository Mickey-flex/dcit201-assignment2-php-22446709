### Question 1 – Encapsulation

**Difference between `private` and `readonly`:**

- `private` controls accessibility. A private property can only be accessed directly from within the class where it is declared.
- `readonly` controls modification. A readonly property can be initialized once and cannot be reassigned afterwards.

**Why is `$studentId` public and readonly while `$scores` is private?**

The `$studentId` property is public so that it can be accessed directly from outside the class. It is readonly because a student's ID should not change after the object has been created.

The `$scores` property is private to prevent external code from accessing or modifying the scores directly. This ensures that scores can only be added and managed through the class methods, which perform validation before storing them.