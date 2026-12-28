// Name: Nana Yaa Agyeiwaa Osei | student ID: 22459451 | 
#  PHP OOP Assignment

## Question 1: Encapsulation

**private vs readonly.** `private` controls *who* can access a property: only code inside the class. `readonly` controls *whether it can change*: it is set once and never again, even by the class itself.

**Why `$studentId` is public readonly.** Other code needs to read the ID, and it must never change. `readonly` makes public access safe, so no getter is needed.

**Why `$scores` is private.** Scores do change as courses are added, but only after being checked. Keeping the array private forces every change through `addScore()`.

## Question 2: Inheritance

**Why SmartPhone can use `$this->name` but not `$this->sku`.** `$name` is `protected`, so the class and all its subclasses can access it. `$sku` is `private`, so only code written inside `Product` can access it. SmartPhone reads it through `getSku()`.

**Overriding `getSku()` in FoodItem** gives:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 10
```

`getSku()` is declared `final`, which means no subclass may redefine it. PHP stops with a fatal error when it loads the class.

## Question 3: Polymorphism

**How `checkout()` gives different results.** It only knows it has a `PaymentMethod`, so it calls `getName()` and `getFee()`. PHP runs the version belonging to the actual object passed in, so each class gives its own name and fee.

**Adding a gift voucher.** Add one class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`. `checkout()`, the interface and the existing payment classes stay the same.

## Question 4: Abstraction

**Why `export()` is final but `formatHeader()` and `formatRow()` are abstract.** The steps (header, rows, footer) are the same for every report, so `export()` is `final` to stop a subclass changing them. The formatting differs, so each subclass must write its own `formatHeader()` and `formatRow()`.

**Roles.**
- **Interface (`Exportable`)**: a contract saying what an exporter can do. `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`)**: shared data and code for exporters, with gaps for subclasses to fill. It cannot be instantiated.
- **Trait (`Timestampable`)**: a small reusable method that any class can use, related or not.

