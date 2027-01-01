# Publishing the portfolio demo

## Repository layout

Serve only the contents of the public_html directory. The PHP application reads its configuration and source from the sibling private directory. Keep populated configuration, database exports, backups and visitor data out of Git.

GitHub hosts the source code. Running the demo requires a PHP host and a MySQL or MariaDB database.

## GoogieHost

1. Create a [free PHP hosting account](https://googiehost.com/freephphosting), choose an available subdomain, verify your email and wait for it to be provisioned. Open the hosting control panel. Check the actual panel limits before uploading.
2. In the PHP selector, choose a supported PHP 8.x version such as 8.4. Confirm PDO MySQL, mbstring and sessions are enabled. Set display_errors off and log_errors on. Keep error logs outside public_html. The entry point also disables displaying errors.
3. Under MySQL management create a database and unique user with a strong password. Record the exact prefixed database name, database host, username and password in your private password manager. Import `schema.sql` using phpMyAdmin. The schema contains only the two demo tables. It needs no staff dump. If the panel permits, restrict runtime privileges to SELECT, INSERT, UPDATE and DELETE on those tables.
4. Open File Manager. Place the **contents** of `public_html/` in the domain's public_html. Place `private/` alongside public_html under the same parent directory. Do not put the release ZIP, private folder, SQL, configuration, docs or tests in the web root. Check that PHP can include the sibling folder. If the provider blocks private folders, use a host supporting the layout instead of exposing credentials.
5. Inside the private directory, copy `demo-src/config.example.php` to `config.php`. Set the DSN to `mysql:host=HOST;dbname=DATABASE;charset=utf8mb4` using the control panel values. Enter the database user, password and a new random 64-character secret. Set app_url to the exact public HTTPS origin. Leave https true and staff false. Limit file access to the hosting account. No Composer install, shell, cron or root privileges are required for the public demo.
6. Confirm the certificate is active, enable the host's HTTPS redirect and open the HTTPS address. The app rejects cleartext requests and unexpected hosts with production settings. Confirm direct requests for /private/config.php and /schema.sql are unavailable. Do not share the link until the checks in TESTING.md pass.
7. If the dashboard is busy or a limit is reached, check the host's resource usage and private PHP error log. Workspaces expire after 30 minutes idle or two hours total. Stale rows are purged in bounded batches on new visits, resets and sampled requests. No worker is required. If there is no traffic, expired data can remain stored until the next cleanup. Review retention regularly.
8. Add the verified live link to GitHub, your portfolio and résumé. Keep a local backup of the release files. To roll back, restore the previous public and private source folders together, preserving the host's private config.

## Practice inbox

Verification and recovery are simulated inside each fictional account. The release has no real mail delivery, provider settings or staff sign-in pages.

## References

[GoogieHost PHP plan and File Manager](https://googiehost.com/freephphosting) · [GitHub Pages hosting model](https://docs.github.com/en/pages/getting-started-with-github-pages/what-is-github-pages) · [OWASP authorization guidance](https://cheatsheetseries.owasp.org/cheatsheets/Authorization_Cheat_Sheet.html)
