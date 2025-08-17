# CRUD Maintenance System

## Description
A simple CRUD (Create, Read, Update, Delete) system built with **PHP Native**, **Bootstrap**, and **MySQL (phpMyAdmin)**.  
The system is designed to manage:
- Customer data
- Technician data
- Maintenance list data

---

## Technologies Used
- **Frontend:** Bootstrap (via CDN), HTML, CSS  
- **Backend:** PHP Native  
- **Database:** MySQL (phpMyAdmin)  

---

## Features
- CRUD Data Pelanggan (Create, Read, Update, Delete)  
- CRUD Data Teknisi  
- CRUD List Data Maintenance  
- Responsive UI with Bootstrap  

---

## ⚙️ Setup Instructions
1. Clone or download this repository.  
2. Place the project folder into your **htdocs** (if using XAMPP).  
3. Import the database:
   - Open **phpMyAdmin**  
   - Create a new database (e.g., `pm25_uk`)  
   - Import the file **pm25_uk.sql** from this project  
4. Update the database configuration in `koneksi.php` if needed:
   ```php
   $servername = "localhost";
   $username   = "root";
   $password   = "";
   $dbname     = "pm25_uk";
5. Run the project by accessing in browser:
   http://localhost/pm25_uk_riza_fv/

---

## AI Support Explanation
During development, IBM Granite AI was used to:
- Generate PHP & MySQL CRUD code 
- Debug errors and optimize queries  
- Suggest database structure design 
- Write project documentation (README.md)
- Prepare presentation slides
