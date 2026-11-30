# L2 Task 2 - Prove three things (read-only except one temporary line, removed afterwards)

## Claim 1 - Which server software answers (two independent sources)
- Source A (PHP): server-check.php fact 1 = <<< Apache/2.4.x (Win64) OpenSSL/... PHP/8.x >>>
- Source B (DevTools -> Network -> main request -> Response Headers -> `Server:`) = <<< same >>>
- Two sources agree -> conclusion: <<< Apache >>>

## Claim 2 - Is .htaccess read? (nonsense-line test)
1. In a folder you can browse (e.g. htdocs/week11/lesson2/), create `.htaccess` containing one nonsense line:
   `ThisIsNotARealDirective on`
2. Reload a page in that folder.
   - Result: <<< 500 Internal Server Error >>>
   - error.log line: <<< "...\.htaccess: Invalid command 'ThisIsNotARealDirective'..." >>>
3. REMOVE the line (or delete the file). Reload. Page recovered? <<< yes, 200 >>>
- What the 500 proves: Apache opened and parsed .htaccess on every request.
- If the test had gone the other way (page loaded fine with the nonsense line): .htaccess is NOT being read
  (`AllowOverride None`, or the server is not Apache / is Nginx). Then none of my .htaccess rules
  (Options -Indexes, rewrites, headers) would work and I would have to put them in the main config.

## Claim 3 - Which php.ini is in force, and one setting inside it
- Loaded php.ini (fact 5): <<< C:\xampp\php\php.ini >>>
- Setting chosen: `post_max_size`  value from ini_get(): <<< 40M >>>
- Located inside the file (line number): <<< post_max_size=40M at line ... >>>
- Matches? <<< yes >>>   (Note: phpinfo()/server-check shows the file PHP really loaded - there can be several php.ini files on disk.)
