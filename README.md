# Analytics Legacy Refactor

Test task with two parts:

1. MySQL optimization
2. PHP legacy refactor

---

## Project structure

```txt
mysql/
php/
````

---

# Part A — MySQL

Legacy analytics database contains:

* bad datatypes
* no indexes
* duplicated URLs
* slow GROUP BY queries
* VARCHAR dates

Goal:
optimize schema and reporting queries for high-load scenarios.

---

# Part B — PHP

Legacy PHP script processes orders and writes report into file.

Goal:
refactor procedural code into simple OOP service with:

* validation
* logging
* safe file writing
* cleaner architecture

---

## Branches

### MySQL optimization

```txt
feature/mysql-optimization
```

### PHP refactor

```txt
feature/php-service
```

# PHP Service Refactor

## What was changed

Legacy procedural PHP script was refactored into `ReportApp` class.

## Features

- OOP structure
- validation of orders
- only `paid` orders with `amount > 0` are counted
- total paid calculation
- valid orders count
- average amount calculation
- safe file writing with `LOCK_EX`
- logging into `app.log`
- exception handling

## Run

```bash
php php/report.php
````

## Example output

```txt
Start report
Valid orders: 2
Total paid: 400
Avg amount: 200
File: php/report.txt
```