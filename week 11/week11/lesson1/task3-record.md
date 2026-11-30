# L1 Task 3 - A real virtual host

Copy `task3-vhost/project/` into htdocs as `carinderia/` (or point DocumentRoot at your real project).

Steps done:
- [ ] hosts line added (hosts-line.txt)
- [ ] vhost block added (httpd-vhosts.conf.snippet), `httpd -t` said Syntax OK
- [ ] Apache restarted
- [ ] http://carinderia.test serves the project  -> screenshot: <<< FILL IN >>>
- [ ] http://localhost still works

Directory listing test (project/files/ has .htaccess with `Options -Indexes`):
- Before adding .htaccess: http://carinderia.test/files/ showed <<< file listing >>>
- After adding it: <<< 403 Forbidden >>>
- (If you still see a listing, AllowOverride is not All for that Directory - see snippet.)

## Why `Options -Indexes` is a security setting, not tidiness
A directory listing hands a stranger a map of your server: backup files (`db.sql.bak`), old versions,
config copies, uploads and anything you forgot was there. Attackers do not have to guess filenames,
they just read them. Turning it off means a folder with no index page returns 403 instead of revealing its
contents - you decide what is public, not the folder's accidental contents.
