# L1 Task 1 - Read your own server

Open http://localhost/week7/index.php (any earlier page). DevTools -> Network -> reload (Ctrl+R).
Click a request -> Headers tab for status + Content-Type; size is in the Size column.

| # | URL | Status | Content-Type | Size |
|---|-----|--------|--------------|------|
| 1 | main document (e.g. /week7/index.php) | <<< FILL IN >>> | <<< text/html; charset=UTF-8 >>> | <<< >>> |
| 2 | asset 1 (e.g. a .css or image) | <<< >>> | <<< >>> | <<< >>> |
| 3 | asset 2 | <<< >>> | <<< >>> | <<< >>> |
| 4 | a URL that does not exist (/week7/nope.php) | 404 | text/html | <<< >>> |

## Same requests in the access log (found by hand)
File: `C:\xampp\apache\logs\access.log`  (open in VS Code, Ctrl+End, or search the filename)

Format of a line:  `IP - - [date] "METHOD /path HTTP/1.1" STATUS BYTES`

Paste the matching lines:
```
<<< 127.0.0.1 - - [..] "GET /week7/index.php HTTP/1.1" 200 ... >>>
<<< asset line >>>
<<< asset line >>>
<<< 127.0.0.1 - - [..] "GET /week7/nope.php HTTP/1.1" 404 ... >>>
```
Check: the browser's 404 and the log's 404 are the same request.
