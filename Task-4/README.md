# Task 4 - Security Enhancements

## Features
- Prepared Statements: Used ? placeholders + bind_param to prevent SQL Injection.
- Form Validation: Client-side (JS) + Server-side (PHP) - Title min 3 chars, empty fields blocked.
- User Roles: Admin can delete posts, Editor can only view/add. Tested with ?role=admin / ?role=editor.
- XSS Protection: Used htmlspecialchars() to display posts safely.

## How to Run
1. Start XAMPP
2. Database `blog_bd`, Tables `posts` and `users`
3. Open `localhost/Task-4/index.php`