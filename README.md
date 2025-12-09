\# Letter Generator (PHP + mPDF)



Local setup:

1\. Copy `.env.example` to `.env` and fill values.

2\. `composer install`

3\. Create writable dirs: `mkdir -p storage/pdfs storage/tmp \&\& chown -R www-data:www-data storage` (adjust user)

4\. Start server: `php -S localhost:8000` or deploy to your web server.



CI/CD:

\- On push to `main`, GitHub Actions builds and rsyncs the site to your server using SSH\_PRIVATE\_KEY, DEPLOY\_USER, DEPLOY\_HOST, DEPLOY\_PATH secrets.



