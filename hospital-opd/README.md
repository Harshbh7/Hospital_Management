# 🏥 Hospital OPD Management System

![Hospital OPD Banner](assets/img/banner.png)

A modern, responsive, and efficient **Outpatient Department (OPD) Management System** built with Core PHP and MySQL. Designed to streamline hospital operations, manage patient records, schedule appointments, and digitize prescriptions with a premium user interface.

## 🚀 Features

- **📊 Real-time Dashboard**: Quick overview of total patients, doctors, today's appointments, and prescriptions.
- **👥 Patient Management**: Complete CRUD functionality for patient records including medical history.
- **👨‍⚕️ Doctor Directory**: Manage doctor profiles, specializations, and availability schedules.
- **📅 Appointment Scheduling**: Seamless booking system for patient-doctor consultations with status tracking (Pending, Completed, Cancelled).
- **💊 Digital Prescriptions**: Modern interface to issue and manage digital prescriptions with diagnosis and medicine details.
- **🎨 Premium UI**: Built with **Tailwind CSS** for a clean, medical-themed, and fully responsive experience.
- **⚡ AJAX Enabled**: Smooth interactions without page reloads using jQuery AJAX.
- **🔔 Smart Notifications**: Integrated with **SweetAlert2** for elegant user feedback.

## 🛠️ Tech Stack

- **Backend**: PHP (Core)
- **Database**: MySQL (MySQLi Extension)
- **Frontend**: Tailwind CSS, HTML5, CSS3
- **Interactivity**: jQuery, AJAX
- **Components**: Bootstrap Icons, SweetAlert2, Google Fonts (Inter)

## 📁 Project Structure

```text
 hospital-opd/
 ├── assets/             # Images and design assets
 ├── config/             # Database connection settings
 ├── includes/           # Reusable components (header, footer, navbar)
 ├── modules/            # Core feature modules
 │   ├── appointments/   # Appointment CRUD
 │   ├── doctors/        # Doctor Management
 │   ├── patients/       # Patient Management
 │   └── prescriptions/  # Prescription issuing
 ├── dashboard.php       # Main analytics page
 ├── hospital_opd.sql    # Database schema
 └── index.php           # Entry point
```

## ⚙️ Installation Guide

1. **Clone the Project**:
   ```bash
   git clone <repository-url>
   ```

2. **Database Setup**:
   - Open PHPMyAdmin or any MySQL client.
   - Create a database named `hospital_opd`.
   - Import the `hospital_opd.sql` file located in the root directory.

3. **Configuration**:
   - Navigate to `config/db.php`.
   - Update your database credentials (host, username, password, dbname).

4. **Run the Application**:
   - Place the project folder in your local server directory (e.g., `htdocs` for XAMPP).
   - Access it via `http://localhost/HospitalManagement/hospital-opd`.

## 📸 Screenshots

*(Add screenshots of your dashboard and modules here to showcase the UI)*

---

### 📝 License
This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

### 🤝 Contributing
Contributions, issues, and feature requests are welcome! Feel free to check the [issues page](issues).

---
*Built with ❤️ for a better healthcare experience.*
