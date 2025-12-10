Clinic App (PHP + PDO + Bootstrap)
--------------------------------
1. Place this folder into your web server root (e.g., XAMPP htdocs or Laragon www).
2. Import schema.sql into MySQL, or run the SQL to create database `doctor_02_11_2025`.
   Example (command-line):
     mysql -u root -p < schema.sql
3. DB config is in db.php (host=127.0.0.1, db=doctor_02_11_2025, user=root, pass='')
4. Open in browser: http://localhost/clinic_app/index.php or adjust path as needed.
5. Files included:
   - index.php, header.php, footer.php
   - doctors.php, edit_doctor.php, delete_doctor.php
   - appointments.php, edit_appointment.php, delete_appointment.php
   - db.php, schema.sql
6. Notes:
   - Prepared statements are used. For production add CSRF protection, stronger validation.
   - appointment_date accepts DATETIME in format YYYY-MM-DD HH:MM:SS (optional).
