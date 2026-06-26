# CoWork Space

A web-based campus workspace management system developed to help students and faculty easily check the availability of classrooms and laboratories across different academic blocks. The application provides real-time room availability based on scheduled time slots, room navigation, and communication with the administrator.

## 📌 Overview

CoWork Space is designed for educational institutions to simplify classroom and laboratory management. Users can view whether a room is **Free** or **Reserved** according to the timetable, find room locations, and communicate with the administrator through an integrated chat feature.

## ✨ Features

* 🔐 User Authentication (Login & Signup)
* 🏫 View classroom and laboratory availability
* ⏰ Time slot-wise room status (Free / Reserved)
* 🏢 Support for multiple academic blocks:

  * CB (Central Block)
  * AB1 (Academic Block 1)
  * AB2 (Academic Block 2)
* 🗺️ Room navigation and directions
* 💬 Live Chat with Administrator
* 📱 Responsive and user-friendly interface
* 🗄️ Database-driven room information

## 🛠️ Technology Stack

### Frontend

* HTML5
* CSS3
* JavaScript

### Backend

* PHP

### Database

* MySQL

### Server

* XAMPP (Apache + MySQL)

## ⚙️ Installation

1. Install XAMPP.
2. Clone or download this repository.
3. Copy the project folder into:

```text
C:\xampp\htdocs\
```

4. Start **Apache** and **MySQL** from the XAMPP Control Panel.
5. Import the provided MySQL database into phpMyAdmin.
6. Configure the database connection in:

```text
dbconfig/config.php
```

7. Open the application in your browser:

```text
http://localhost/CoWork-Space/
```

## 💡 How It Works

1. Users create an account or log in.
2. Select the desired academic block (CB, AB1, or AB2).
3. View room and laboratory availability based on the timetable.
4. Rooms currently in use are marked as **Reserved**, while available rooms are marked as **Free**.
5. Users can access directions to rooms for easy navigation.
6. If assistance is required, users can communicate with the administrator using the integrated chat feature.

## 🎯 Objectives

* Improve classroom and laboratory utilization.
* Reduce confusion regarding room availability.
* Provide an easy way to locate rooms within campus blocks.
* Enhance communication between users and administrators.

## 🚀 Future Enhancements

* Admin dashboard for timetable management
* Real-time room occupancy updates
* Email notifications
* Mobile application support
* Faculty scheduling module
* Interactive campus map



## 📷 ScreenShots
### home page
![alt text](<Screenshot 2026-06-26 224401.png>)
### user login
![alt text](image-1.png)
### Blocks
![alt text](image-2.png)
### Room and Lab Status
![alt text](image-3.png)
### Room Directions
![alt text](image-5.png)
### Chat with Admin
![alt text](image-4.png)
