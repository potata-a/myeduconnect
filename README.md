# MyEduConnect – Vulnerable Platform
## CCS6324 Ethical Hacking & Penetration Testing | Trimester 2610

> ⚠️ WARNING: This application is DELIBERATELY VULNERABLE. For educational use in an isolated lab environment ONLY. Never deploy to the internet.

## Quick Setup on Ubuntu Server VM

### 1. Clone the repo
```bash
git clone https://github.com/YOUR_USERNAME/myeduconnect.git /var/www/html/myeduconnect
```

### 2. Set permissions
```bash
sudo chown -R www-data:www-data /var/www/html/myeduconnect
sudo chmod 777 /var/www/html/myeduconnect/uploads
```

### 3. Import database
```bash
mysql -u eduuser -ppassword123 myeduconnect < /var/www/html/myeduconnect/schema.sql
```

### 4. Configure Apache VirtualHost
```bash
sudo nano /etc/apache2/sites-available/myeduconnect.conf
```
Paste:
```
<VirtualHost *:80>
    ServerName myeduconnect.local
    DocumentRoot /var/www/html/myeduconnect
    <Directory /var/www/html/myeduconnect>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```
```bash
sudo a2ensite myeduconnect.conf
sudo a2dissite 000-default.conf
sudo systemctl reload apache2
```

### 5. Start the REST API
```bash
cd /var/www/html/myeduconnect/api
npm install
node server.js &
```

### 6. Test
- Web app: http://192.168.56.101/
- REST API: http://192.168.56.101:8080/api/courses
- Admin login: admin / admin123

## Deliberate Vulnerabilities
| ID | Type | Location |
|---|---|---|
| V-01 | SQL Injection | login.php, courses.php, API |
| V-02 | Stored XSS | course_view.php (comments), profile.php (bio) |
| V-03 | Reflected XSS | courses.php (search) |
| V-04 | IDOR | course_view.php?id=, /api/user/:id |
| V-05 | Unrestricted File Upload | admin/upload.php |
| V-06 | Weak SSH credentials | root:admin123 |
| V-07 | Exposed MySQL port 3306 | mysqld.cnf |
| V-08 | Apache directory listing | /uploads/ |
| V-09 | MD5 password hashing | auth.php |
| V-10 | Cleartext HTTP (no TLS) | Entire platform |
| V-11 | Plaintext card storage | payments table |
| V-12 | Unauthenticated API endpoints | /api/users, /api/payments |
