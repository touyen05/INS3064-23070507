# Homework 14 — Security checklist
Student: Do To Uyen — 23070507

Implementation audit (runtime verification on XAMPP still required).

## 1. CSRF protection
- [x] Per-session random token; `Csrf.php`, rotated at login.
- [x] Hidden token in every POST form including logout; GET search is read-only.
- [x] Bootstrap rejects missing or invalid tokens with HTTP 403 before routing.

## 2. XSS prevention
- [x] `h()` wraps dynamic text and attribute values with htmlspecialchars and ENT_QUOTES, UTF-8.
- [x] Views audited: layout, products/index and form, categories/index and form, auth/login and register, user/profile and change-password. Layout content is rendered template HTML, not raw user input.

## 3. SQL injection
- [x] ProductModel, CategoryModel and UserModel use prepared statements; filters and integer offset bound.
- [x] PDO emulated prepares disabled in Database.php.

## 4. Headers
- [x] nosniff, DENY, X-XSS-Protection, Referrer-Policy and CSP in Security.php. CSP restricts scripts to self, with no inline handlers. Legacy X-XSS-Protection is included for the rubric, not relied upon.

## 5. Rate limiting
- [x] Five failures per IP within 15 minutes; lock for 15 minutes at threshold, remaining minutes displayed, HTTP 429.
- [x] Reset after successful login; file locks serialize same-IP attempts; storage protected by Apache .htaccess.

## 6. Upload security
- [x] Extension allowlist, finfo MIME, 2 MB maximum, getimagesize verification.
- [x] Random filename, upload directory restricted to generated image filenames and no CGI execution. Requires Apache AllowOverride enabled.

## 7. Authentication
- [x] PASSWORD_DEFAULT hashing, session ID regeneration, 30-minute inactivity expiry (valid remember cookie may restore login), hashed remember tokens with expiry.

## 8. Additional measures
- [x] Generic application errors, detailed server logs, display_errors disabled, database config separate from source logic.
- [ ] Production deployment requires HTTPS and a dedicated least-privilege database account; local XAMPP defaults are for demo only.

## Runtime checks (perform locally before submission)
- [ ] Register/login/logout; profile and password changes.
- [ ] POST without token returns 403; valid token works.
- [ ] Script-like product name rendered as text; search accepts quotes without database error.
- [ ] Verify five headers in Network response; five failures lock login, correct login blocked until expiry.
- [ ] Upload genuine image; reject renamed non-image and oversized file.
