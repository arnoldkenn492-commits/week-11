# WEEK 11 COMPLETE PROGRESS SUMMARY
## Web Servers — Apache, Nginx & Virtual Hosts
**Lessons:** Week 11, Lesson 1 — Apache Core and Virtual Hosts; Lesson 2 — The Server, Observed  
**Environment:** Windows 10/11, XAMPP, Apache, PHP  
**Date completed:** December 1, 2026

---

# MY DEVELOPMENT ENVIRONMENT

- Operating system: Windows
- Local server package: XAMPP
- Apache version: Apache/2.4.58 (Win64)
- OpenSSL version: 3.1.3
- PHP version: 8.2.12
- Main web directory: `C:\xampp\htdocs\`
- Apache configuration: `C:\xampp\apache\conf\httpd.conf`
- Virtual hosts configuration: `C:\xampp\apache\conf\extra\httpd-vhosts.conf`
- PHP configuration: `C:\xampp\php\php.ini`
- Apache access log: `C:\xampp\apache\logs\access.log`
- Apache error log: `C:\xampp\apache\logs\error.log`

# WEEK 11 — LESSON 1
## Apache Core and Virtual Hosts

### Task 1 — Read the Server Core

Practiced inspecting HTTP requests using Chrome DevTools Network and Apache logs.

Successfully triggered a 404 request using:

`http://localhost/week7/nope.php`

Matching Apache access-log evidence:

```text
::1 - - [30/Nov/2026:22:41:28 +0800] "GET /week7/nope.php HTTP/1.1" 404 295
```

Result: 404 Not Found confirmed.

### Task 2 — Trigger and Diagnose Errors

**A. Directory without an index file**

Created an empty directory:

`C:\xampp\htdocs\week11\emptydir\`

Opened:

`http://localhost/week11/emptydir/`

Result: Apache displayed a directory listing.

Access-log evidence:

```text
"GET /week11/emptydir/ HTTP/1.1" 200 794
```

This demonstrated that directory indexing was enabled.

**B. PHP syntax error**

Created a PHP syntax error in:

`C:\xampp\htdocs\week11\break-me\broken.php`

Apache error-log evidence:

```text
PHP Parse error: syntax error, unexpected token "echo", expecting "," or ";" in C:\xampp\htdocs\week11\break-me\broken.php on line 4
```

Result: PHP parse error successfully detected and identified on line 4.

Note: The browser displayed HTTP 200 during this test, rather than the expected 500. The PHP parse error was confirmed in the Apache error log. Do not report HTTP 500 as verified for this particular test.

**C. Missing CSS**

Temporarily renamed the CSS file and restored it afterward.

The exact missing `style.css` 404 was not conclusively verified in the available access-log evidence. Unrelated source-map 404 entries appeared in the log.

### Task 3 — Virtual Host Challenge

Added the following entry to the Windows hosts file:

`C:\Windows\System32\drivers\etc\hosts`

```text
127.0.0.1 carinderia.test
```

Enabled the virtual-host configuration in:

`C:\xampp\apache\conf\httpd.conf`

```apache
Include conf/extra/httpd-vhosts.conf
```

Added this configuration to:

`C:\xampp\apache\conf\extra\httpd-vhosts.conf`

```apache
<VirtualHost *:80>
    ServerName localhost
    DocumentRoot "C:/xampp/htdocs"
</VirtualHost>

<VirtualHost *:80>
    ServerName carinderia.test
    DocumentRoot "C:/xampp/htdocs/carinderia"

    <Directory "C:/xampp/htdocs/carinderia">
        Require all granted
        AllowOverride All
    </Directory>
</VirtualHost>
```

Tested the Apache configuration:

```cmd
C:\xampp\apache\bin\httpd.exe -t
```

Result:

```text
Syntax OK
```

Restarted Apache successfully in XAMPP.

Initially, the hostname did not resolve. Fixed this by flushing the Windows DNS resolver cache:

```cmd
ipconfig /flushdns
```

Verified with:

```cmd
ping carinderia.test
```

Result:

```text
Pinging carinderia.test [127.0.0.1]
Reply from 127.0.0.1
```

Successfully opened:

`http://carinderia.test`

Result: My Carinderia project page loaded successfully.

### .htaccess Security Test

Created:

`C:\xampp\htdocs\carinderia\files\.htaccess`

Contents:

```apache
Options -Indexes
```

Tested directory listing behavior.

- Without `.htaccess`, directory listing was visible.
- With `Options -Indexes`, Apache returned 403 Forbidden.

Result: Directory listing successfully disabled.

---

# WEEK 11 — LESSON 2
## The Server, Observed

Important lesson instruction: Reading only — change nothing in server configuration. The tasks inspect server behavior and configuration.

### Task 1 — Build and Run server-check.php

Created:

`C:\xampp\htdocs\carinderia\server-check.php`

Built a diagnostic page containing eleven server facts:

1. PHP version
2. Server software
3. Server name
4. Server address
5. Server port
6. Document root
7. PHP SAPI
8. Loaded php.ini
9. Memory limit
10. Upload maximum file size
11. POST maximum size

The diagnostic page uses a secret key and PHP `hash_equals()` to protect access.

Behavior:

- Correct secret key: displays all eleven diagnostic facts.
- Incorrect or missing key: returns HTTP 404 Not Found.

Result: Successful.

### Task 2 — Prove Three Things

**Proof 1: Identify server software using two independent sources**

PHP diagnostic output:

```text
Server software: Apache/2.4.58 (Win64) OpenSSL/3.1.3 PHP/8.2.12
```

Chrome DevTools Network → Headers → Response Headers:

```text
server: Apache/2.4.58 (Win64) OpenSSL/3.1.3 PHP/8.2.12
x-powered-by: PHP/8.2.12
```

Conclusion: Both PHP and HTTP response headers identify Apache as the web server, running PHP 8.2.12.

**Proof 2: Verify whether Apache reads .htaccess**

Original `.htaccess`:

```apache
Options -Indexes
```

Temporarily added a deliberately invalid directive:

```apache
Options -Indexes
THIS_IS_NOT_A_REAL_APACHE_DIRECTIVE
```

Opened:

`http://carinderia.test/files/`

Result: HTTP 500 Internal Server Error.

This proved Apache was reading `.htaccess` and rejecting the invalid directive.

Removed the invalid line and kept:

```apache
Options -Indexes
```

Refreshed the page.

Result: HTTP 403 Forbidden.

Conclusion: Apache reads and applies `.htaccess`. If the invalid directive had not changed the response, it would suggest that `.htaccess` was not being applied or that overrides were disabled.

**Proof 3: Identify active php.ini and locate a setting**

Active PHP configuration file:

```text
C:\xampp\php\php.ini
```

Located the active setting:

```ini
memory_limit=512M
```

Additional diagnostic values:

```text
upload_max_filesize: 40M
post_max_size: 40M
```

Result: Successful.

### Task 3 — Make the Silent Failure Speak

Reused my Week 8 student form project:

`C:\xampp\htdocs\week8\`

Original form file:

`add-student.php`

The form contains these fields:

- Name
- Score
- Section

The original validation includes:

- Name is required.
- Score is required.
- Section must be 3-A or 3-B.
- Score must be a whole number from 0 to 100.

Created a temporary test copy:

`add-student-test.php`

Used the temporary copy to avoid changing the original Week 8 form.

Changed the form action to:

```html
<form method="post" action="add-student-test.php">
```

Added a large textarea and a button to generate 41 MB of test data:

```html
<div class="field">
    <label for="payload">Large test data</label>
    <textarea id="payload" name="payload" rows="4"></textarea>
    <button type="button" onclick="document.getElementById('payload').value = 'A'.repeat(41 * 1024 * 1024)">
        Generate 41 MB test data
    </button>
</div>
```

Verified the generated text length in the browser console:

```javascript
document.getElementById('payload').value.length
```

Expected output:

```text
42991616
```

PHP diagnostic settings:

```text
post_max_size: 40M
upload_max_filesize: 40M
```

**Before adding the guard:**

Submitted valid student information:

```text
Name: Test Student
Score: 85
Section: 3-A
```

Generated and submitted 41 MB of text.

PHP discarded the POST fields because the request exceeded `post_max_size`.

The form incorrectly displayed:

```text
Name is required.
Score is required.
Please choose section 3-A or 3-B.
```

This reproduced the silent failure: the application reported missing required fields even though valid information had been entered.

**After adding the four-line guard:**

Added immediately after `session_start()` in the temporary test file:

```php
if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($_POST)
    && (int) ($_SERVER["CONTENT_LENGTH"] ?? 0) > 0) {
    exit("Request too large. PHP post_max_size limit: " . ini_get("post_max_size"));
}
```

Submitted the same oversized data again.

Actual output:

```text
Request too large. PHP post_max_size limit: 40M
```

Result: Successful. The application now explains the actual cause instead of displaying misleading validation errors.

**Apache access-log evidence:**

Used PowerShell:

```powershell
Select-String -Path "C:\xampp\apache\logs\access.log" -Pattern "POST /week8/add-student-test.php"
```

Matching entries:

```text
[01/Dec/2026:01:22:50 +0800] "POST /week8/add-student-test.php HTTP/1.1" 200 2354
[01/Dec/2026:01:23:25 +0800] "POST /week8/add-student-test.php HTTP/1.1" 200 2354
```

Latest request details:

- Request: POST `/week8/add-student-test.php`
- HTTP status: 200
- Response size: 2354 bytes
- POST size tested: 41 MB
- PHP `post_max_size`: 40M

The HTTP status was 200 because PHP successfully returned an explanatory response page. The application detected the oversized request; it did not need to return an HTTP error status.

---

# FINAL PROGRESS

## Week 11 Lesson 1

- Apache core and access logs: practiced.
- 404 request: confirmed.
- Directory listing behavior: confirmed.
- PHP syntax error: confirmed in error log.
- Missing CSS: exact 404 still needs verification.
- Virtual host: working.
- `.htaccess` directory protection: working.

## Week 11 Lesson 2

- Task 1: Diagnostic page and secret-key protection completed.
- Task 2: Server software, `.htaccess`, and `php.ini` evidence completed.
- Task 3: Oversized POST failure reproduced, guard added, and Apache access-log entry recorded.

## CLEANUP REMINDERS

Before considering the project fully cleaned up:

1. Delete the temporary file `C:\xampp\htdocs\week8\add-student-test.php` after saving the evidence.
2. Keep the original `add-student.php` unchanged.
3. Keep the `.htaccess` file containing only `Options -Indexes`.
4. Remove `server-check.php` or keep it protected and inaccessible to unauthorized visitors.
5. Do not change `php.ini` or Apache configuration unnecessarily.
6. Verify the Carinderia virtual host still loads at `http://carinderia.test`.

**Overall:** The hands-on activities for Week 11 Lessons 1 and 2 have been completed, with the missing-CSS 404 test from Lesson 1 still requiring exact verification if the assignment requires every individual result.
