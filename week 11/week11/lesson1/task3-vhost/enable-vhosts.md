# Enable vhosts and restart

1. Copy `httpd.conf` to `httpd.conf.bak` (C:\xampp\apache\conf\).
2. In httpd.conf make sure this line is NOT commented (no leading #):
   `Include conf/extra/httpd-vhosts.conf`
3. Paste the snippet into conf\extra\httpd-vhosts.conf.
4. Test the config before restarting. In a terminal:
   `C:\xampp\apache\bin\httpd.exe -t`   ->  must print `Syntax OK`
5. XAMPP Control Panel: Stop Apache, Start Apache.
6. Browse http://carinderia.test  (and check http://localhost still works).

If Apache will not start: restore httpd.conf.bak / httpd-vhosts.conf, read apache\logs\error.log.
