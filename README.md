````markdown
# Modular PHP Project

## Overview
The **Modular PHP Project** provides a robust, reusable framework for building secure and scalable web applications.  
It is designed for easy integration into any PHP project and includes a collection of core utilities, helpers, and exception handling classes.  
This framework streamlines development and enforces best practices.

---

## Directory Structure

- **src/Exceptions/**  
  Custom exception classes and error handling (e.g., `ErrorHandler.php`).

- **src/Helpers/**  
  A comprehensive set of helper classes for:
  - CSRF protection  
  - Token management  
  - Database operations  
  - Date/time utilities  
  - Device tracking  
  - Encryption  
  - Environment configuration  
  - File uploads  
  - Fingerprinting  
  - Form protection  
  - Data validation  
  - Hashing  
  - HTTP request/response handling  
  - Localization  
  - Mailing (`MailerInterface.php`, `SmtpMailer.php`)  
  - Model utilities  
  - Picture handling  
  - Query building  
  - Rate limiting  
  - Data sanitization  
  - Session management  
  - String manipulation  
  - Suspicious activity logging  
  - Visit protection  

---

## Features

- **Security**: Built-in CSRF protection, rate limiting, and suspicious activity logging.  
- **Extensibility**: Add new helpers or exceptions to suit your application's needs.  
- **Modularity**: Organized by functionality, making it easy to maintain and scale.  
- **Best Practices**: Uses modern PHP features (namespaces, strict types, etc.).  

---

## Getting Started

### 1. Install via Composer from download

Add the repository to your main project’s `composer.json`:

```json
{
    "require": {
        "modular/modular": "dev-main"
    },
    "repositories": [
        {
            "type": "path",
            "url": "C:/Users/Username/Downloads/modular"
        }
    ],
    "minimum-stability": "dev",
    "prefer-stable": true
}
````

Then run:

```bash
composer install
```

Composer will download the package into your project’s `vendor` directory and set up autoloading.

---

### 2. Include the Autoloader

```php
require_once __DIR__ . '/vendor/autoload.php';
```

---

### 3. Use the Helpers and Classes

```php
use Modular\Core\Helpers\Csrfprotection;

$csrf = new Csrfprotection();
```

---

## Example Use Cases

* Secure form handling with CSRF protection
* Rate limiting API endpoints
* Centralized error handling
* Database query building and validation
* Sending emails via SMTP

---

## License

This project is licensed under the **MIT License**.

---

## Author

**Omaine Lewis**
lewisomaine@yahoo.com

*Feel free to contribute or customize the framework to fit your needs!*