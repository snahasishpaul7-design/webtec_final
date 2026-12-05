# Written Answer Guide

This guide follows the assignment sections. The runnable scripts in this folder demonstrate the coding tasks. The worksheet refers to lecture slides that were not included with the prompt, so exact week numbers requested from slide 8 cannot be confirmed here.

## 1. What PHP Is

### 1.1 Fill in the blanks

- PHP means PHP: Hypertext Preprocessor.
- PHP scripts execute on the server; the browser receives plain HTML.
- PHP files use the `.php` extension.
- PHP was first released in 1995 by Rasmus Lerdorf.
- Example servers: Apache, Nginx, and IIS.
- Example databases: MySQL and PostgreSQL.
- PHP is free and open-source.

### 1.2 Follow the request

Order: **B, C, A, E, D**. The browser does not receive the PHP source in a normally configured server response; the server runs PHP and returns its output, usually HTML.

### 1.3 View Page Source

```html
<!DOCTYPE html>
<html>
<body>
<h1>Welcome</h1>
<p>Today is a lab day.</p>
<p>Bring your laptop.</p>
</body>
</html>
```

The PHP block is replaced by the HTML string it prints.

### 1.4 What can PHP do?

| Situation | Feature |
|---|---|
| Save registration details in MySQL | Databases |
| Hash a password | Encryption |
| Personal welcome for each logged-in user | Dynamic pages |
| Remember a user after closing the tab | Cookies and sessions |
| Restrict marks page to admin | Access control |
| Generate a PDF certificate | More than HTML |
| Read and display notices from a text file | Files |
| Collect and validate sign-up details | Forms |

The four week numbers must be copied from slide 8 of the course lecture slides; that slide was not included with the assignment file.

### 1.5 PHP or JavaScript?

1. JS; 2. PHP; 3. JS; 4. PHP; 5. JS; 6. PHP; 7. PHP; 8. JS. JavaScript can immediately warn that the email field is empty. PHP should validate again on the server and save valid registration data in the database.

## 2. Getting Started

### 2.1 XAMPP

XAMPP commonly expands to **Cross-platform, Apache, MariaDB, PHP, Perl** (older materials may say MySQL). Put served PHP files in the `htdocs` folder. If `test.php` is directly inside it, visit `http://localhost/test.php`. The installation, starting Apache, and locating the actual `htdocs` folder are hands-on checks to do on the student's computer.

### 2.2 Hello World and URL paths

| File in htdocs | URL path |
|---|---|
| `HelloWorld.php` | `localhost/HelloWorld.php` |
| `Application/index.php` | `localhost/Application/index.php` |
| `week8/lab1.php` | `localhost/week8/lab1.php` |
| `test/hello.php` | `localhost/test/hello.php` |

Double-clicking opens a `file:///...` address. The browser treats the file as local content and does not send it to Apache/PHP, so PHP may appear as source or fail to run.

### 2.3 PHP inside HTML

Use an HTML heading, then PHP output for the sample name, student ID, and department, with the requested plain HTML line between them. In View Page Source, the PHP tags are absent and their output appears. Renaming a PHP script to `.html` usually makes Apache serve it as ordinary HTML, so PHP code is not executed; revert the extension to `.php`.

### 2.4 Troubleshooting

| Case | Likely cause | Fix |
|---|---|---|
| A | Opened from disk using `file:///` | Start Apache and visit the script through `http://localhost/...` |
| B | Typo in URL (`helo.php`) | Use the exact filename `hello.php` |
| C | Apache port conflict or configuration problem | Check the XAMPP log; stop the other program using the port or configure Apache's port, then restart it |
| D | PHP syntax error | Inspect the reported line and nearby preceding lines for missing semicolons, quotes, braces, or parentheses; correct and reload |

### 2.5 Find the real mistake

- Script A: the `$name = "Rafi"` assignment is missing a semicolon. Correct it to `$name = "Rafi";`.
- Script B: the opening quote in `$course = "Web Technologies;` is never closed. Correct it to `$course = "Web Technologies";`.

## 3. Syntax Basics

### 3.1 Fix the broken script

The assignment misses a semicolon after `$name`, uses `+` instead of `.` to join text, and uses `$NAME` instead of the case-sensitive `$name` variable. Correct version:

```php
<?php
$name = "Karim";
echo "Hello, " . $name;
echo "Welcome " . $name;
?>
```

### 3.2 Case sensitivity

The first line works: `Echo` is accepted as a case-insensitive language keyword and `$city` exists. The second refers to `$City`, a different variable, because variable names are case-sensitive. It prints an empty value for the undefined variable (and can produce a warning depending on PHP settings). Change `$City` to `$city`.

### 3.3 Comments

The script prints only `E`; the first four echo statements are commented out. PHP source comments are server-side and do not appear in the browser response. The code samples in this project omit comments as requested.

### 3.4 echo and print

Part A: print `<h2>PHP</h2>` and `Study PHP at php.net` once with `echo`, then repeat them with `print`.

Part B: `print` displays `Hi` and returns `1`; echo then displays that return value. Browser output: `Hi1`.

Part C: `echo` can accept multiple comma-separated arguments and has no return value. `print` accepts one argument and returns `1`.

### 3.5 Quotes

Part A output, each on its own rendered line:

1. `I like Mango`
2. `I like $fruit`
3. `I like Mango`
4. `Length: 5`

Double quotes interpolate variables; single quotes keep `$fruit` literal. `strlen("Mango")` is 5.

### 3.6 Profile card

`profile.php` prints the requested sample profile and counts 12 characters in `Nadia Rahman` (the space counts). Replace the sample values with your own. Comments are omitted per the user's instruction.

## 4. Variables and Data Types

### 4.1 Variable names

| Name | Valid? | Reason |
|---|---|---|
| `$age` | Valid | Starts with a letter |
| `$1st_place` | Invalid | Cannot start with a digit after `$` |
| `$_total` | Valid | An underscore is allowed first |
| `$my-name` | Invalid | Hyphen is not allowed in a variable name |
| `$Name` | Valid | Case is allowed |
| `age` | Invalid | Missing `$` |
| `$first_name` | Valid | Underscore is allowed |
| `$total_2` | Valid | Digits are allowed after the first character |

`$name` and `$Name` are different variables.

### 4.2 Arithmetic

`shop.php` prints item Notebook, quantity 4, total 50, then total 75 after quantity changes to 6.

### 4.3 var_dump predictions

1. `int(7)`
2. `string(5) "seven"`
3. `int(25)`
4. `string(3) "205"`
5. `float(5.5)`
6. `string(2) "34"`

`+` converts the numeric string to a number and adds; `.` converts values to strings and concatenates.

### 4.4 Data types

Example values in `types.php`: string `"PHP"`, integer `42`, float `3.14`, boolean `true`, array `[1, 2, 3]`, and `NULL`. `echo true` prints `1`; `echo false` prints an empty string.

### 4.5 Indexed arrays

`fruits.php` prints Mango, 3, Orange, then the updated array with Banana changed to Guava. The prediction in Part B is `4 40`. For 8 items indexed from zero, the last index is **7**.

### 4.6 Associative arrays

`student.php` demonstrates the requested fields and updates. In `foreach ($car as $x => $y)`, `$x` holds the current key and `$y` holds its value.

### 4.7 Objects

Part A is demonstrated by `book.php`. A class is the template; `new Book()` creates an object; `->` accesses an object's property or method. The old `Car()` constructor is not a constructor in PHP 8 because constructors must be named `__construct`; use `public function __construct()`.

## 5. Control Flow

### 5.1 Conditions and operators

The grades for 85, 72, 65, 55, and 30 are **A+, A, B, C, F**. `grade.php` demonstrates the grading function.

| Expression | Result |
|---|---|
| `5 > 3 && 2 > 4` | false |
| `5 > 3 || 2 > 4` | true |
| `!(5 == 5)` | false |
| `10 >= 10` | true |
| `7 != 8` | true |

### 5.2 `==` and `===`

| Line | Result |
|---|---|
| `"7" == 7` | true |
| `"7" === 7` | false |
| `0 == false` | true |
| `0 === false` | false |
| `1.0 == 1` | true |
| `1.0 === 1` | false |

With `$age = "18"`, `$age === 18` is false. `===` checks both value and type.

### 5.3 switch and match

`roles.php` demonstrates both. The switch prediction prints `Two Three Done`. With a `break` after each case's echo, it prints only `Two`. In a switch, string `"2"` loosely matches numeric case `2`; match uses strict comparison, so string `"2"` does not match integer arm `2`.

### 5.4 while and do...while

`loops.php` demonstrates counting 1 through 10, summing to 5050, and the countdown. The supplied do...while runs once and prints `The number is: 10`, because the condition is checked after the first pass. `while` checks before its body; `do...while` always runs its body at least once.

### 5.5 for and foreach

`loops.php` prints the 7 times table, even numbers 2 through 20, a color list, and marks totaling 245.

### 5.6 break and continue

Part A: with `continue`, 8 is skipped and the total is **32**. With `break`, the loop stops when it reaches 8, so the total is **4**. Part B is demonstrated in `loops.php`: it skips even values and prints 1, 3, 5, 7, 9.

### 5.7 Mini project

`table.php` creates the 1-to-10 odd/even table and prints **Total of even numbers: 30**.

## 6. Functions and Classes

### 6.1 Function parts

In `addNumbers(int $a, int $b)`, the function name is `addNumbers`, parameters are `$a` and `$b`, and `return $a + $b` is the return statement. `echo addNumbers(5, 5)` is the call. `functions.php` also demonstrates multiply and isEven.

### 6.2 Defaults and return types

`functions.php` demonstrates both requested calls and prints `Good morning, Nadia!`, `Good evening, Karim!`, `180`, and `150`. Parameters with defaults go last so callers can omit trailing optional arguments without leaving earlier required parameters unspecified.

### 6.3 Built-ins

| Call | Result |
|---|---|
| `strlen("Bangladesh")` | `10` |
| `strtoupper("php class")` | `PHP CLASS` |
| `str_replace("cat", "dog", "I have a cat")` | `I have a dog` |
| `trim("  AIUB  ")` | `AIUB` |
| `count([4, 8, 15, 16, 23, 42])` | `6` |
| `in_array("PHP", ["HTML", "CSS", "JS"])` | `false` |
| `isset($zz)` when undefined | `false` |
| `empty(0)` | `true` |

`builtins.php` trims the phrase, uppercases it, prints the trimmed length (15), and replaces `WELCOME` with `HELLO` in the uppercase text.

### 6.4 Scope

The original function does not have access to the global `$tax` automatically. It may warn about an undefined variable and return 100 (depending on error handling). Passing the tax as a parameter fixes it; `scope.php` demonstrates `total(100, 0.1)` returning 110.

### 6.5 Classes and objects

`book.php` creates a Book class with public title and author properties. In the matching task: template = class; object variable = property; object function = method; creates an object = `new`; current object = `$this`; access operator = `->`.

### 6.6 Constructors and private properties

`student_class.php` defines private name and CGPA properties, a constructor, getters, and `isHonors()`. Accessing `$s1->name` from outside the class causes an error because the property is private. That protects internal state and ensures access happens through methods.

## 7. Student Result Page

`result.php` uses the sample student data, a five-course associative array, a typed average function, a foreach table, and grade selection. It produces average **77.4** and grade **A**. Change the sample identity and marks for your own submission.

## Personal checklist

The XAMPP install/start checks and browser checks require your local machine. The profile and student details should also be personalized before submitting if your instructor expects your own name and ID.
