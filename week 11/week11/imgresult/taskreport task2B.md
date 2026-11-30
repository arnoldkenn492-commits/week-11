### Task 2B — PHP Internal Server Error

**URL:** `http://localhost/week11/break-me/broken.php`

**Expected HTTP status:** 500 Internal Server Error

**Cause:** A missing semicolon in the PHP code causes a syntax or parse error.

**Error location:** `broken.php`, line 4 (verify against your actual error log).

**Why production websites hide errors:**

Production websites usually disable `display_errors` to prevent visitors from seeing sensitive information such as server file paths, source code details, and database information. Instead, the actual error is recorded in the server error log, which administrators can inspect to diagnose the problem.
