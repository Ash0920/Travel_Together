# Admin pages

1. Import the database schema into MySQL or MariaDB. The admin pages use the `admin`, `booking` and `messages` tables.
2. Check the database settings in the site's main `configuration.php`. The admin pages use the same ones.
3. Create an admin account from the project folder. Running it again for the same username resets the password.

   ```
   php admin/create-admin.php yourname
   ```

4. Open `/admin/` on the site and sign in.

Old MD5 passwords in the `admin` table no longer work. Reset them with the command above.
