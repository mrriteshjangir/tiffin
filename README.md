# Online tiffin service

A website for a home food (tiffin) delivery service.

## Features

- Landing page with shared layout files
- Login and logout
- Reusable validation and database helpers

## Built with

PHP, MySQL, HTML, CSS, JavaScript

## Run locally

You need PHP with the `mysqli` extension and MySQL or MariaDB. A bundle such as XAMPP has both.

1. Create a database named `tiffin`. The schema is not included in this repository.
2. Check the connection settings in `db-config.php`.
3. Start the server:

   ```sh
   php -S localhost:8000
   ```

4. Open <http://localhost:8000/>.

## Notes

- The `core/` folder holds [W3Layouts](https://w3layouts.com) templates used for the design.
