NeuroVault

Neurology Department Patient Record Management System

NeuroVault is a web-based hospital management application designed to streamline patient information management and clinical workflows within a neurology department. It provides a centralized environment for handling patient registration, medical records, consultations, clinical observations, inpatient admissions, and billing operations.

Built with PHP and MySQL, the system uses role-based access control to provide dedicated functionality for administrators, doctors, assistant doctors, and receptionists.

---

Overview

Managing patient information across different departments requires an organized and reliable system. NeuroVault brings essential patient management operations into a centralized digital platform, helping healthcare staff maintain structured records and coordinate patient workflows.

The application covers the patient journey, from initial registration and clinical assessment to consultation, admission, and billing.

Core Modules

1. Administration

- Administrative dashboard.
- User and role management.
- Doctor and specialty management.
- Financial reports and payment summaries.
- Database backup functionality.

2. Patient Management

- New patient registration.
- Patient profile management.
- Unique patient identification.
- Medical history and visit records.
- Medical document uploads.
- Patient record tracking.

3. Clinical Management

- Patient consultation queue.
- Clinical observations and patient complaints.
- Blood pressure and heart rate recording.
- Body temperature and weight recording.
- Diagnosis and consultation notes.
- Prescription management.
- Patient medical history access.

4. Inpatient Management

- Patient admission management.
- Inpatient treatment planning.
- Admission and discharge workflows.
- Patient record tracking.

5. Billing & Payments

- Patient registration and service charges.
- Payment record management.
- Receipt generation.
- Cash, UPI, and Card payment modes.
- Razorpay payment gateway integration.
- Payment verification.

6. Authentication & Security

- Role-based authentication.
- Session management.
- Role-specific dashboards.
- Email-based OTP password recovery.
- Activity logging.

---

Application Workflow

flowchart TD
    A[Patient Registration] --> B[Patient Visit Creation]
    B --> C[Assistant Doctor Assessment]
    C --> D[Patient Vitals Recording]
    D --> E[Doctor Consultation]
    E --> F[Diagnosis and Prescription]
    F --> G{Admission Required?}
    G -->|Yes| H[Inpatient Management]
    G -->|No| I[Billing and Payment]
    H --> I
    I --> J[Receipt Generation]

Technology Stack

Layer| Technology
Frontend| HTML5, CSS3, JavaScript
UI Framework| Bootstrap
Backend| Core PHP
Database| MySQL
Database Access| MySQLi
Email Service| PHPMailer
Payment Gateway| Razorpay API
Dependency Management| Composer
Local Server| Apache (XAMPP)

System Architecture

NeuroVault follows a role-based, database-driven web application architecture.

- Presentation Layer: Provides user interfaces and dashboards for different system roles.
- Application Layer: Handles authentication, business logic, patient workflows, consultations, and payment processing.
- Database Layer: Stores patient information, medical records, visits, consultations, admissions, payments, and activity logs.
- Integration Layer: Supports email communication and online payment processing through external services.

Database Modules

The application uses a MySQL relational database with tables supporting the following operations:

- User accounts and doctor specialties.
- Patient visits and medical documents.
- Patient vitals and consultations.
- Inpatient admissions.
- Payment transactions.
- Activity logs.

Installation & Configuration

Requirements

- PHP 8.x
- MySQL / MariaDB
- Apache Web Server
- Composer
- XAMPP (recommended for local development)

1. Clone the Repository

git clone https://github.com/meet-modi-20/NeuroVault.git

2. Configure the Project

Move the project directory into the XAMPP "htdocs" folder.

C:\xampp\htdocs\NeuroVault

3. Configure the Database

1. Start Apache and MySQL from XAMPP.
2. Open phpMyAdmin.
3. Create a database named "neurovault1".
4. Import the provided "neurovault1.sql" file.
5. Update database connection settings in "connect.php".

4. Install Dependencies

composer install

5. Configure External Services

Set up the required credentials for:

- SMTP email service through PHPMailer.
- Razorpay API for online payment processing.

Use environment variables or a private configuration file for sensitive credentials.

Project Structure

NeuroVault/
│
├── admin/
├── receptionist/
├── assistant_doctor/
├── doctor/
│
├── config/
├── includes/
├── uploads/
│
├── index.php
├── login.php
├── logout.php
├── connect.php
├── session.php
│
├── neurovault1.sql
├── composer.json
└── README.md

---

NeuroVault — Centralizing Patient Records. Streamlining Clinical Workflows.
