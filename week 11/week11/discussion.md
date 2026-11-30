# Week 11 discussions (starter answers - reword in your own voice)

## Lesson 1: static vs PHP look the same to a visitor
The browser only sees status, headers and a body, so a .html file and a .php page that outputs HTML are
indistinguishable. For an authorised security test that means I can't tell from looking; I have to probe:
look at response headers (X-Powered-By, Server, cookie names like PHPSESSID), file extensions and error pages,
try how the site handles unusual input, and compare timing/behaviour. Which parts execute code is exactly
where injection can live - so every dynamic-looking input (query string, form, header, cookie) is a candidate
to test, within the agreed scope. (Weeks 15-16.)

## Lesson 2: how many failures in my project are silent?
Examples: post_max_size dropping $_POST, a file upload that fails on size/permissions, a swallowed exception
in a catch with no log, an email that never sends, a failed fetch that shows nothing, a 404 on one asset.
A user can't report what they can't see, so I must make failures visible: log them, show an honest message,
and check logs/monitoring myself instead of waiting for complaints.
