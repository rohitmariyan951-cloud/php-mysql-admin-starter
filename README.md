# Modernized PHP + MySQL Admin Panel Starter

A clean, sanitized **PHP & MySQL CRUD Admin Panel** inspired by my 2026 legacy website modernization project — rebuilt with modern safety habits and a clean responsive layout.

## Key Improvements Highlighted
- **PDO Prepared Statements** instead of raw string-interpolated queries
- **Output Escaping** (`htmlspecialchars`) across all dynamic table cells
- **Responsive Searchable Table** with clean status badges and inline add/delete actions
- **Separate Config Template** (`config.example.php`) so credentials never enter Git history

## Local Setup (PHP + MySQL / XAMPP)
1. Import `schema.sql` into MySQL.
2. Copy `config.example.php` to `config.php` and update credentials.
3. Run:
   ```bash
   php -S localhost:8000
   ```
4. Open `http://localhost:8000`.

*Built by [Rohit Marian](https://github.com/rohitmariyan951-cloud) · Sanitized template containing no proprietary client data.*
