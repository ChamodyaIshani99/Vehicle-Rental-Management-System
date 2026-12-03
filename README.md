# Vehicle Rental Management System (PHP + MySQL)
1. Copy the `vehicle_rental` folder to `C:\xampp\htdocs\`.
2. Start Apache and MySQL in XAMPP (PHP 8.1+).
3. phpMyAdmin -> Import -> `database.sql`.
4. Open http://localhost/vehicle_rental/register.php and create an account.
5. Make it admin (SQL tab):
   UPDATE vehicle_rental.users SET role='admin' WHERE email='your@email.com';
6. Logout and login again.
