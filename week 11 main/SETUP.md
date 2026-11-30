# Week 11 – Students API (setup guide)

A small JSON API for the `wst_demo` students table, a page that uses it, and an API key lock.

## Files

| File | Job |
|---|---|
| `db.php` | PDO connection to `wst_demo` (same as Week 7) |
| `api_keys.sql` | creates the `api_keys` table |
| `make-key.php` | makes a random key and saves it (command line only) |
| `api/guard.php` | checks the `Authorization: Bearer` key, sends 401 if it fails |
| `api/students.php` | `GET` lists students, `POST` adds one |
| `api/.htaccess` | lets Apache pass the Authorization header to PHP |
| `index.html` | the page that fetches and shows the students |

## 1. Set up

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy everything inside `htdocs/` from the zip into `C:\xampp\htdocs\`. You should end up with:
   ```
   C:\xampp\htdocs\db.php
   C:\xampp\htdocs\index.html
   C:\xampp\htdocs\make-key.php
   C:\xampp\htdocs\api_keys.sql
   C:\xampp\htdocs\api\guard.php
   C:\xampp\htdocs\api\students.php
   C:\xampp\htdocs\api\.htaccess
   ```
3. Make sure `wst_demo` and its `students` table exist (from Week 7). If not, run `wst_demo.sql` from Week 7 in phpMyAdmin. Add a few students so there is something to list.
4. Open phpMyAdmin → select `wst_demo` → **SQL** tab → paste `api_keys.sql` → **Go**.

## 2. Make your API key

Open a terminal (Command Prompt) and run:

```
cd C:\xampp\htdocs
C:\xampp\php\php.exe make-key.php
```

It prints a 64-character key. **Copy it now**, it is shown only once. It is also saved in the `api_keys` table.

If `php` is not recognised, use the full path above (`C:\xampp\php\php.exe`).

## 3. Try it

**Browser page:** open `http://localhost/index.html`, paste the key, click **Load**. Type a name and click **Add** to create a student, and the list refreshes.

**curl (use `curl.exe` in PowerShell):**

```
# no header -> 401
curl.exe -i http://localhost/api/students.php

# wrong key -> 401
curl.exe -i -H "Authorization: Bearer 0000000000000000000000000000000000000000000000000000000000000000" http://localhost/api/students.php

# right key -> 200 and the students
curl.exe -i -H "Authorization: Bearer YOUR_KEY_HERE" http://localhost/api/students.php

# POST a student -> 201
curl.exe -i -X POST -H "Authorization: Bearer YOUR_KEY_HERE" -d "{\"name\":\"Test Student\"}" http://localhost/api/students.php
```

Take screenshots of the first three. That is your proof for Task 4. The 401 body should be only `{"error":"Unauthorized"}`.

## 4. Revoke a key (optional check)

In phpMyAdmin SQL tab:

```sql
UPDATE api_keys SET revoked_at = NOW() WHERE id = 1;
```

The same key now returns 401. To undo: `UPDATE api_keys SET revoked_at = NULL WHERE id = 1;`

## Troubleshooting

- **Right key still gives 401:** check that `api/.htaccess` was copied (it is a hidden file on some systems) and restart Apache.
- **"Could not find driver" or connection error:** MySQL is not running, or the database name is not `wst_demo`.
- **`Table 'api_keys' doesn't exist`:** step 1.4 was skipped.
- **Blank name returns 422:** this is correct, the name is required.

## Finishing the project

1. `git init` (if needed), then commit after each task with your own messages, for example "Add GET endpoint", "Add fetch page", "Add POST", "Add API key guard".
2. Do not commit your real key. It lives in the database, not in the files.
3. Fill in your AI Usage Log: say what was AI-generated, what you tested and what you changed.
4. Judge your work against the four criteria: it works, it is well written, it is yours, and your AI use was honest.

## If your files are in a subfolder

If you unzipped into `C:\xampp\htdocs\htdocs\` (or any subfolder), put that folder name in every URL, for example `http://localhost/htdocs/index.html` and `http://localhost/htdocs/api/students.php`. Run `make-key.php` from inside that same folder.

## If a correct key still gives 401

Check the `api_keys` table in phpMyAdmin. `revoked_at` must be empty (NULL). If it has a date, run:

```sql
ALTER TABLE api_keys MODIFY revoked_at DATETIME NULL DEFAULT NULL;
UPDATE api_keys SET revoked_at = NULL;
```
