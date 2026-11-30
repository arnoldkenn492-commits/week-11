# L2 Task 1 - server-check.php

1. Open `server-check.php`, replace SECRET_KEY with your own long random string.
   (Generate one: `php -r "echo bin2hex(random_bytes(16));"` or any password generator.)
2. Run: http://localhost/week11/lesson2/server-check.php?key=YOURKEY
3. Paste the eleven facts here:
```
<<< FILL IN - output of the page >>>
```
4. Request WITHOUT the key (and with a wrong key). Status code returned: **404** <<< confirm in Network tab >>>
   Body: a normal "Not Found" page, not a PHP error and not blank.
   Why 404 and not 403: a 403 says "something is here but you can't see it". 404 admits nothing.
