# Travel_Together

A tour booking website built with PHP and MySQL. Visitors can browse tour packages, sign up, book a tour and send a contact message.

## What you need

- PHP 8 with the `mysqli` extension
- MySQL 8 or MariaDB 10.4 or later
- An internet connection in the browser, because some fonts, icons, scripts and photos load from other sites

[XAMPP](https://www.apachefriends.org/) includes both PHP and MariaDB. Without XAMPP, on Ubuntu or Debian:

```sh
sudo apt install php-cli php-mysql mariadb-server
```

## Set up with XAMPP

1. Clone the repository into XAMPP's `htdocs` folder (`C:\xampp\htdocs` on Windows):

   ```sh
   git clone https://github.com/Ash0920/Travel_Together.git
   ```

2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Open <http://localhost/phpmyadmin>, choose **Import**, select `database/schema.sql` from the repository, and run the import. This creates a database named `trip` and its tables.
4. Open <http://localhost/Travel_Together/index.php>.

The site connects as `root` with no password, which is XAMPP's default, so there is nothing else to configure.

## Set up from the command line

1. Clone the repository and go into it:

   ```sh
   git clone https://github.com/Ash0920/Travel_Together.git
   cd Travel_Together
   ```

2. Make sure MySQL or MariaDB is running, then create the database and its tables. If your root account has a password, add `-p`:

   ```sh
   sudo mysql --default-character-set=utf8mb4 < database/schema.sql
   ```

3. Create a database user for the site. Choose your own password in place of `choose-a-password`:

   ```sh
   sudo mysql -e "CREATE USER 'travel'@'localhost' IDENTIFIED BY 'choose-a-password'; GRANT SELECT, INSERT, UPDATE, DELETE ON trip.* TO 'travel'@'localhost';"
   ```

4. Start the site with that user:

   ```sh
   DB_USERNAME=travel DB_PASSWORD='choose-a-password' php -S localhost:8000
   ```

5. Open <http://localhost:8000>.

PHP's built-in server is for local use only, not for a public site.

## Create an admin account

The admin area at `admin/` lists bookings and enquiries. No admin account exists until you create one. From the repository folder, run this with the same database settings the site uses:

```sh
DB_USERNAME=travel DB_PASSWORD='choose-a-password' php admin/create-admin.php yourname
```

With XAMPP on Windows, no settings are needed:

```sh
C:\xampp\php\php.exe admin/create-admin.php yourname
```

It asks for a password. Running it again for the same name resets the password.

## Database settings

`configuration.php` reads these environment variables and falls back to the defaults. The database name is always `trip`.

| Variable | Default |
| --- | --- |
| `DB_SERVER` | `localhost` |
| `DB_USERNAME` | `root` |
| `DB_PASSWORD` | empty |

## Check that it works

| Page | What to do | Where it is saved |
| --- | --- | --- |
| `abc.php` | Sign up. You are sent to the login page. | `users` |
| `login.php` | Log in with that account. You are sent to `welcome.php`. | |
| `b1.php` | Book a tour. A thank-you message appears. | `booking` |
| `contact.php` | Send a message. A confirmation appears. | `messages` |
| `admin/` | Sign in as the admin. The booking and message above are listed. | |

To see the saved rows, open the `trip` database in phpMyAdmin, or run:

```sh
sudo mysql trip -e "SELECT * FROM booking; SELECT * FROM messages; SELECT id, username, email FROM users;"
```

## About the schema

`database/schema.sql` was rebuilt from the queries in the PHP files. Columns that no query mentions are marked `GUESS` in that file. The column types are choices too, because the queries do not show them. If you still have the original database, compare the two before relying on this one.

## Known problems

- The **Logout** link on `welcome.php` leads to a page that does not exist.
- A contact message or sign-up that contains an apostrophe (`'`) fails with an error, because `contact.php` and `abc.php` put the text straight into the SQL. This is also a security hole, so do not put the site online until it is fixed.
- Signing up with a username or email that is already registered fails with a server error instead of a message.
- The nine tour package pages (`Bali.html`, `paris.html` and so on) show without styling. They load it from `script.viserlab.com`, which has removed those files.
