# L1 Task 2 - Trigger and diagnose errors

Use the files in `break-me/` (copy that folder to htdocs/week11/break-me/). Restore after each test.

## (a) Folder with no index page
1. Make an empty folder `htdocs/week11/emptydir/` (no index file).
2. Visit http://localhost/week11/emptydir/
3. Result: <<< a directory listing (Options Indexes is on in XAMPP) OR 403 Forbidden >>>
4. Log line: <<< paste from access.log >>>
(If you got a listing, that is exactly what Task 3's `Options -Indexes` removes - after that you get 403.)

## (b) Broken PHP -> 500
1. Visit http://localhost/week11/break-me/broken.php  (it has a deliberate syntax error)
2. Browser shows: <<< blank page or generic error; status 500 (see Network tab) >>>
3. Error log: `C:\xampp\apache\logs\error.log` (and `C:\xampp\php\logs\php_error_log` if present)
   Exact file and line found WITHOUT the browser telling me:
```
<<< [..] PHP Parse error: syntax error, unexpected ... in C:\xampp\htdocs\week11\break-me\broken.php on line 4 >>>
```
4. Why a production site shows nothing on the page for the same error:
   Because `display_errors` is Off in production. Error text can reveal file paths, code and database
   details to attackers, so the server sends a blank/generic 500 to the visitor and writes the real cause
   to the error log, where only the owner can read it. (XAMPP shows errors because it is a dev setup.)

## (c) Renamed CSS -> 404
1. Visit http://localhost/week11/break-me/styled.html  (links to `style.css`)
2. Rename `style.css` to `style-old.css`, reload.
3. Network panel: <<< style.css  404 Not Found, type stylesheet >>>
4. Page loads but unstyled. The HTML still gets 200 - one broken asset does not fail the page.
5. Rename it back.
