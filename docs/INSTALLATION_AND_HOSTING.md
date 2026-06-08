# Installation and Hosting Guide

This guide explains how the full private CrossFix project can be installed locally and hosted online.

> The public GitHub repository is a showcase version only. It does not include the full working source code.

---

## Recommended Hosting Method

CrossFix is a **PHP and MySQL** web application, so it should be hosted on a platform that supports:

- PHP 8.x or newer
- MySQL or MariaDB
- Apache or LiteSpeed server
- phpMyAdmin or another database import tool
- File Manager or FTP access

### Best option for this project

Use **shared PHP/MySQL hosting**, such as:

- Hostinger PHP hosting
- cPanel hosting
- Any standard Linux hosting with PHP and MySQL

### Do not use these for the full application

The full CrossFix app should **not** be hosted on GitHub Pages, Netlify or a static-only platform because those services do not run PHP/MySQL database applications by default.

---

## Local Installation Using XAMPP

### 1. Install XAMPP

Install XAMPP with Apache, PHP and MySQL.

### 2. Copy the project folder

Place the full private project folder inside:

```text
C:/xampp/htdocs/CrossFix
```

Expected local structure:

```text
htdocs/
└── CrossFix/
    ├── app/
    ├── assets/
    ├── database/
    ├── public/
    └── index.php
```

### 3. Start Apache and MySQL

Open XAMPP Control Panel and start:

- Apache
- MySQL

### 4. Create the database

Open phpMyAdmin:

```text
http://localhost/phpmyadmin
```

Create a database called:

```text
crossfix
```

### 5. Import the SQL file

In phpMyAdmin:

1. Select the `crossfix` database
2. Click **Import**
3. Upload the private SQL schema/seed file
4. Click **Go**

### 6. Configure local database settings

In the private project, update:

```text
app/config/config.php
```

Example local configuration:

```php
return [
    'app_name' => 'CrossFix',
    'app_env' => 'development',
    'app_base' => '/CrossFix/public',
    'asset_base' => '/CrossFix',
    'db_host' => 'localhost',
    'db_name' => 'crossfix',
    'db_user' => 'root',
    'db_pass' => '',
    'max_upload_mb' => 5,
];
```

### 7. Open the local website

Use:

```text
http://localhost/CrossFix/public
```

---

## Online Hosting Setup Using Hostinger or cPanel

### 1. Create a hosting account

Use a hosting plan that supports PHP and MySQL.

### 2. Create a MySQL database

In the hosting dashboard:

1. Go to **Databases**
2. Create a new MySQL database
3. Create a database user
4. Give the user access to the database
5. Save the database name, username, password and host

### 3. Import the database

Use phpMyAdmin from the hosting control panel:

1. Open phpMyAdmin
2. Select the hosted database
3. Click **Import**
4. Upload the SQL schema/seed file
5. Run the import

### 4. Upload project files

Upload the full private CrossFix project into:

```text
public_html/
```

Recommended structure:

```text
public_html/
├── app/
├── assets/
├── database/
├── public/
└── index.php
```

### 5. Update hosted configuration

In the private project, update:

```text
app/config/config.php
```

Example hosted configuration:

```php
return [
    'app_name' => 'CrossFix',
    'app_env' => 'production',
    'app_base' => '/public',
    'asset_base' => '',
    'db_host' => 'YOUR_HOSTED_DB_HOST',
    'db_name' => 'YOUR_HOSTED_DB_NAME',
    'db_user' => 'YOUR_HOSTED_DB_USER',
    'db_pass' => 'YOUR_HOSTED_DB_PASSWORD',
    'max_upload_mb' => 5,
];
```

The exact `app_base` and `asset_base` values may need to be adjusted depending on whether the domain points to `public_html` or directly to the `public` folder.

### 6. Protect private folders

Make sure folders such as these are not directly browsable:

```text
app/
database/
storage/
```

Use `.htaccess` rules where needed.

### 7. Test the hosted website

Check these pages and workflows:

- Homepage
- Register
- Login
- Client dashboard
- Helper dashboard
- Admin dashboard
- Query submission
- CrossBot response
- Helper matching
- Messaging
- Admin helper approval
- Reports
- Uploads

---

## Common Hosting Issues

### CSS or JavaScript not loading

Check `asset_base` in the config file.

### Login redirects not working

Check `app_base` in the config file.

### Database connection failed

Check database host, name, username and password.

### Uploads not working

Check folder permissions for upload folders.

### CrossBot endpoint not responding

Check API path and hosted URL path configuration.

---

## Security Checklist Before Hosting

- Remove real passwords from any public files
- Use demo accounts only
- Do not upload private API keys
- Do not upload real user data
- Check database credentials are private
- Keep full code repository private
- Use HTTPS if available
- Disable directory listing
- Keep upload folders protected
