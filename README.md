# RoadRescue-Roadside-Assistance-System
A PHP and MySQL-based roadside assistance platform that connects drivers with nearby garages and mechanics for vehicle breakdown assistance.

The platform connects drivers with garages and mechanics, allowing users to request roadside services and manage assistance requests through dedicated dashboards.

## 🎯 Project Objectives

- Provide a platform for roadside vehicle assistance.
- Connect drivers with garages and mechanics.
- Simplify vehicle breakdown service requests.
- Allow garages to manage mechanics and services.
- Provide separate dashboards for different user roles.
- Improve the management of roadside assistance requests.

## 👥 User Roles

### 1. Driver
- Register and log in to the platform.
- Access the driver dashboard.
- Submit roadside assistance requests.
- View request history.
- Track assistance requests.
- Manage profile information.

### 2. Garage Owner
- Manage garage information.
- Manage mechanics.
- Manage available services.
- View and manage incoming requests.
- Access the garage dashboard.

### 3. Mechanic
- Access the mechanic dashboard.
- View incoming jobs.
- Manage job information.
- View job history.
- Manage profile information.

### 4. Administrator
- Access the admin dashboard.
- Manage users.
- Manage garages.
- View and manage requests.
- Access system settings.

## 🛠️ Technologies Used

- **Frontend:** HTML5, CSS3, JavaScript
- **Backend:** PHP
- **Database:** MySQL
- **Development Environment:** VS Code
- **Local Server:** XAMPP / Apache

## 📂 Project Structure

```text
RoadRescue/
├── admin/
├── driver/
├── garage/
├── mechanic/
├── assets/
│   ├── css/
│   └── js/
├── includes/
├── database/
├── config.php
├── config.example.php
├── index.php
├── login.php
├── register.php
├── logout.php
├── README.md
└── .gitignore
```

## ⚙️ Installation and Setup

1. Install XAMPP on your computer.
2. Clone this repository:

   ```bash
   git clone https://github.com/YOUR_USERNAME/RoadRescue-Roadside-Assistance-System.git
   ```

3. Move the project folder into the XAMPP `htdocs` directory.
4. Start Apache and MySQL from XAMPP.
5. Create a MySQL database named `roadside_db`.
6. Import the SQL file from the `database` folder.
7. Configure the database connection using your local configuration.
8. Open the project in your browser:

   ```text
   http://localhost/roadside_ally_php/
   ```

## 🔐 Security

- Passwords are hashed before database storage.
- Database credentials should not be committed to GitHub.
- Administrator setup should use secure credentials.
- Private user information should not be included in the repository.

## 🚀 Future Enhancements

- Real-time GPS location tracking.
- Google Maps integration.
- Email notifications.
- Online payment integration.
- Live communication between drivers and mechanics.
- Mobile-friendly improvements.

## 👨‍💻 Developer

**Project Name:** RoadRescue – Roadside Assistance Management System

**Project Type:** Web Application

**Purpose:** Academic and practical software development project.

---

⭐ If you find this project useful, feel free to explore the repository.
