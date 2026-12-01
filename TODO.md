# TODO - Login & Register redesign

- [x] Update `resources/views/layouts/auth.blade.php` for better error styling (per-field optional)
- [x] Redesign `resources/views/auth/login.blade.php` to use consistent spacing and show field-specific errors
- [x] Redesign `resources/views/auth/register.blade.php` similarly
- [x] Add password visibility toggle to login and register forms
- [x] Add password strength indicator to registration form
- [x] Refactor auth logic to `AuthController` for professional user storage and organization
- [x] Design and implement a responsive application header navbar
- [x] Design and fix the Khmer University Certificate PDF template
- [ ] Test manually: invalid login/register, successful flows, logout
- [x] Verified via `php artisan test` (feature tests now expect redirect)
