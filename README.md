REWEAR — Three Collections | XAMPP / PHP / MySQL

EXISTING INSTALLATION (IMPORTANT)
1. Export rewear_db in phpMyAdmin and back up the old project outside htdocs.
2. Extract this ZIP to a temporary folder. Replace the entire REWEAR folder in C:\xampp\htdocs (not a merge), then copy your previous customer uploads back into uploads without overwriting .htaccess. Adjust the new includes/config.php to your previous local database credentials if necessary. Set MAIN_ADMIN_EMAIL to your own existing main administrator email if different.
3. Start Apache and MySQL. In phpMyAdmin select rewear_db, click Import and import upgrade_existing.sql from this ZIP. This is REQUIRED even if an older Signature upgrade was already run. It removes the six legacy samples and categories other than Fancy, Formal and Casual, and deletes related requests, reports and messages. It preserves other customer listings in the three allowed categories, users and uploads. It also creates admin_applications if missing and adds any missing supplied outfits. Re-running does not duplicate the supplied photo records.
4. Open http://localhost/REWEAR/index.php and press Ctrl+F5.

FRESH INSTALLATION
Import database.sql in phpMyAdmin ONLY if rewear_db does not already exist. It creates the eight tables and 18 supplied products (Fancy 7, Formal 6, Casual 5). Open http://localhost/REWEAR/index.php.

ADMINISTRATION
Open http://localhost/REWEAR/admin-login.php. Fresh installation: admin@rewear.test / RewearDemo123! (change the local demo password before public deployment). Customers may apply for an admin account; only the main administrator may approve it. The header intentionally has no admin login button; access is available from the footer or direct URL.

TESTING
See TEST_CHECKLIST.txt. Actual MySQL and customer workflows must be tested on your XAMPP server. No Netlify or external backend needed.
