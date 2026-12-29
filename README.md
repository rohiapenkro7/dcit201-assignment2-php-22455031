Name: Rohi Agyeiwaa Amakie Apenkro 
ID: 22455031
Repository Link: https://github.com/rohiapenkro7/dcit201-assignment2-php-22455031


- Q1-ENCAPSULATION

# how it runs
it runs with php q1-encapsulation\index.php


# Difference between Private and Readonly

private contols who can access a property. Only the codes inside the class can be read or changed
readonly controls how often a property can be written, it is set once and can  not be changed after, not even a class

# Why $studentid is public readonly
Other codes needs to read the ID, and it must not change after the record is created 

# Why $scores is private
Scores must be able to change, because new courses are added over time. It is private so that only the class can have access to modify

+ output
Student: Afia Oppong (22678910)

-- Valid scores --
DCIT 201 (84): added
DCIT 203 (77): added
MATH 223 (67): added

-- Invalid scores --
DCIT 205 (105): rejected
DCIT 201 (90): rejected
dcit201 (70): rejected

-- Summary --
Courses: 3
Average: 76
Score for DCIT 201: 84

-- Grades --
DCIT 201: A
DCIT 203: B+
MATH 223: C+

-- Protection tests --
Empty name: Name cannot be empty.
Reading $scores: Cannot access private property StudentRecord::$scores
Changing $studentId: Cannot modify readonly property StudentRecord::$studentId
Bad ID: Student ID must be exactly 8 digits.

Yes I used AI for environment setup, and git workflow








- Q2-INHERITANCE

# how it runs

It runs with  php q2-inheritance\Index.php

# Why SmartPhone can use $this->name but not $this->sku

$name is protected, so it can be used inside Product and every class that extends it, directly or indirectly. SmartPhone extends ElectronicItem, which extends Product.
$sku is private, so only code written in Product can use it. A SmartPhone object still has a SKU, but its class reads it through the public method getSku().

# Overriding getSku()

Fatal error: Cannot override final method Product::getSku() in C:\Users\LENOVO THINKPAD T14\dcit201-assignment2-php-22455031\q2-inheritance\FoodItem.php on line 34
Stack trace:
#0 {main}

+ output
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-31
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-30
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (EL-002) - GHS 2,200.00, 24-month warranty, 128GB storage

-- Expiry check on 2026-12-29 --
FD-001: not expired
FD-002: expired

-- Phone after 10% discount --
Galaxy A15 (EL-002) - GHS 1,980.00, 24-month warranty, 128GB storage

-- Is a SmartPhone a Product? --
instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product


Yes I used AI, but to better my understanding of inheritance in php






- Q3-POLYMORPHISM 

# how it runs 
php q3-polymorphism\Index.php


# How checkout() gives different results
Checkout() accepts any object that implements PaymentMethod. The interface guarantees that the object has getName() and getFee(), so checkout() can call them without knowing the class.

Each class writes its own version of these two methods. When checkout() calls $method->getFee($amount), it runs the version belonging to the object that was passed in. 

# add to gift voucher?
A GiftVoucher class that implements PaymentMethod with its own getName() and getFee(), and a GiftVoucher object wherever it is to be used.

# what not to change
checkout(), the PaymentMethod interface and the four existing payment classes.

+ output 
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

-- Invalid mobile money number --
Rejected: Phone number must be 10 digits starting with 0.

I used AI to get the break down of errors




- Q4-ABSTRACTION

# how it runs 
php q4-abstraction\Index.php

# Why export() is final but formatHeader() and formatRow() are abstract

Every report follows the same steps: header, rows, then footer. export() holds those steps and is final, so no subclass can change their order or leave one out.
The formatting differs between CSV and Markdown, so ReportExporter cannot write formatHeader() or formatRow() itself. Making them abstract forces each subclass to provide its own. 

# interface, abstract class and trait
Interface (Exportable) is a contract. It says what an exporter can do, with no code. saveReport() depends only on this, so it works with any exporter.
Abstract class (ReportExporter) is a shared base for related classes. It holds the common data and steps, leaves the formatting to subclasses, and cannot be instantiated.
Trait (Timestampable) is reusable code. It adds stamp() to any class that uses it, without that class having to inherit from a particular parent.

+ output
Index Number,Name,Score
22678910,Afia Oppong,84
22678911,Kwame Asante,72
22678912,Esi Boateng,67

Records: 3. Generated on 2026-12-29

Saved to: C:\Users\LENOVO THINKPAD T14\dcit201-assignment2-php-22455031\q4-abstraction/output/lab_scores.csv

DCIT 201 Lab Scores

| Index Number | Name | Score |
| --- | --- | --- |
| 22678910 | Afia Oppong | 84 |
| 22678911 | Kwame Asante | 72 |
| 22678912 | Esi Boateng | 67 |

Records: 3. Generated on 2026-12-29

Saved to: C:\Users\LENOVO THINKPAD T14\dcit201-assignment2-php-22455031\q4-abstraction/output/lab_scores.md

Error: Cannot instantiate abstract class ReportExporter


I used AI to explain the concept of the question, helping me know how the solution of a requirement can be brought up













