# Crime Record Management System

An online crime reporting system designed as a web application in PHP. It aims to provide comprehensive crime management solutions, such as filing of FIRs (First Information Reports) and checking their status, making it accessible to everyone.

## 🚀 Features

The system is designed with 4 main portals, each serving a specific functionality:

### 1. User Portal
- Register and login securely.
- File a complaint/FIR using Aadhar card verification.
- **Location Feature:** Includes an integrated Google Map that detects your current location and shows the nearest police stations.

### 2. Police Officer Portal
- View assigned cases (cases are assigned randomly to an officer of the nearest police station).
- Update the status of the case (e.g., FIR filed, criminal identified, criminal caught, etc.).

### 3. Station In-Charge Portal
- View all cases assigned to the police officers within that specific station.
- Add new police officers to the police station.

### 4. Police Headquarters Portal
- Add new police stations to different areas/regions.
- View and monitor all cases across all stations.

## 🛠️ Technologies Used
- **Frontend:** HTML, CSS, JavaScript
- **Backend:** PHP
- **Database:** MySQL (`crime_portal.sql`)

## 💻 Installation & Setup

1. **Clone or Download the repository.**
2. **Setup Local Server (e.g., XAMPP, WAMP, or LAMP):**
   - Move the project folder to `htdocs` (for XAMPP) or `www` (for WAMP).
3. **Database Setup:**
   - Open phpMyAdmin (e.g., `http://localhost/phpmyadmin`).
   - Create a new database named `crime_portal` (or as required by the connection string).
   - Import the provided `crime_portal.sql` file into this database.
4. **Run the Application:**
   - Open your browser and navigate to `http://localhost/Crime-Record-Management-System-main/home.php` (adjust the folder name based on your setup).

## 🔑 Test Login Credentials

Here are some default credentials available in the provided database dump for testing the different portals:

- **User Portal:** 
  - Email: `satyansh123@gmail.com`
  - Password: `satyansh`
- **Police Officer Portal:**
  - ID: `a101`
  - Password: `manish`
- **Station In-Charge Portal:**
  - ID: `shah@ananthapura`
  - Password: `shahbaz`
- **Headquarters Portal:**
  - ID: `head@kp`
  - Password: `head`
