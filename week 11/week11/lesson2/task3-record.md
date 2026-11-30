# L2 Task 3 - Make the silent failure speak

Form: task3-form/add-student.php (Week 8 form). `required` attributes removed on purpose so the browser
doesn't block the test. Server validation is unchanged.

## BEFORE (guard switched off)
1. In add-student.php set `$demoBefore = true;`
2. Check your limit: server-check.php fact 10 (XAMPP default post_max_size is usually 40M; to test faster you may
   temporarily lower it in php.ini - NOT needed if you paste > limit. Lowering to 1M and restarting Apache makes
   the test easy; put it back afterwards).
3. Paste a string longer than the limit into the Name field (e.g. 2 million characters - in DevTools console:
   `document.getElementById('name').value = 'x'.repeat(2_000_000)`), fill the others, Save.
4. Result: <<< "Name is required.", "Score is required.", "Please choose section..." - all fields reported missing
   although I filled them >>>
   Why: when the body exceeds post_max_size PHP throws the whole body away; $_POST is EMPTY, so validation sees blanks.

## AFTER (guard on)
1. `$demoBefore = false;`  Repeat the same submission.
2. Result: <<< "Your submission was too large (1.9 MB). The server limit is 1M. Please send less data." >>>
   The guard: `$_POST` empty AND `$_FILES` empty AND `CONTENT_LENGTH > 0` = "something was sent but PHP dropped it".

## Access log line for that request
```
<<< 127.0.0.1 - - [..] "POST /week11/lesson2/task3-form/add-student.php HTTP/1.1" 200 <bytes> >>>
```
Status: <<< 200 >>> (the server happily answered - the failure is invisible at HTTP level, which is why it was "silent").
Size: <<< bytes sent back, not the upload size >>>
Restore php.ini value if you changed it.
