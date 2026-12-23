NeuroVault – Neurology Department Patient Record Management System

NeuroVault is a web-based patient record management system developed to digitize and streamline the daily operations of a neurology department. It provides a centralized platform for managing patient information, clinical records, consultations, admissions, medical documents, and billing activities.

The application follows a role-based access approach, providing dedicated interfaces and functionalities for different hospital staff members.

🎯 Project Objectives

- Digitize patient registration and record management.
- Organize patient visits and clinical workflows.
- Maintain consultation records and prescriptions.
- Manage inpatient admissions and discharge processes.
- Simplify billing and payment management.
- Provide centralized access to patient-related information.

✨ Key Features

1. Admin Module

- Manage system users and their roles.
- Manage doctor accounts and specialties.
- Access administrative dashboards.
- View financial reports and payment summaries.
- Database backup interface.

2. Receptionist Module

- Register new patients.
- Manage patient visits and appointments in the workflow.
- Allocate doctors and consultation rooms.
- Handle patient admission and discharge.
- Upload and manage medical reports.
- Generate payment receipts.
- Manage registration fees and payment records.

3. Assistant Doctor Module

- View the patient vitals queue.
- Record blood pressure and heart rate.
- Record body temperature and weight.
- Add patient complaints and nursing observations.
- Forward patients to the doctor consultation workflow.

4. Doctor Module

- View assigned patient consultation queues.
- Access patient medical history.
- Review recorded patient vitals.
- Record clinical notes and diagnoses.
- Create and manage prescriptions.
- Prepare inpatient treatment plans.
- Initiate patient admission when required.

5. Payment & Billing

- Manage patient registration and file charges.
- Support Cash, UPI, and Card payment modes.
- Integrate Razorpay for online payment processing.
- Verify Razorpay payment responses.
- Generate unique payment receipt numbers.

6. Additional Functionalities

- Patient medical document uploads.
- Email-based OTP password recovery.
- Patient visit tracking and status management.
- Activity logging for important system operations.
- Financial reports with date and payment-mode filters.

🔄 Patient Workflow

The system follows a structured patient management workflow:

1. Receptionist: Registers the patient and creates a visit.
2. Assistant Doctor: Records patient vitals and observations.
3. Doctor: Reviews patient information, performs consultation, records diagnosis, and provides prescriptions.
4. Inpatient Management: Handles admission and treatment plans when required.
5. Receptionist: Manages discharge and billing activities.

🛠️ Technology Stack

Category| Technologies
Frontend| HTML5, CSS3, JavaScript
UI Framework| Bootstrap
Backend| Core PHP
Database| MySQL
Database Connectivity| MySQLi
Email Integration| PHPMailer
Payment Gateway| Razorpay API
Dependency Management| Composer
Development Environment| XAMPP

📂 Project Structure

NeuroVault Project/
│
├── admin_dashboard.php
├── admin_reports.php
│
├── receptionist_dashboard.php
│
├── assistant_doctor_dashboard.php
├── assistant_doctor_vitals.php
│
├── doctor_dashboard.php
├── doctor_consult.php
├── doctor_file.php
├── doctor_patient_history.php
│
├── patient_history.php
├── index.php
├── login.php
├── logout.php
├── forgot_password.php
│
├── connect.php
├── session.php
│
├── razorpay_config.php
├── razorpay_payment.php
├── payment_verification.php
│
├── neurovault1.sql
├── composer.json
├── composer.lock
│
├── style.css
├── admin_style.css
├── login_style.css
├── history_style.css
├── forgot_style.css
│
├── uploads/
└── vendor/

⚙️ Installation & Setup

Prerequisites

- XAMPP
- PHP
- MySQL
- Composer
- Web browser

Step 1: Clone the Repository

git clone https://github.com/your-username/NeuroVault.git

Step 2: Move Project to XAMPP

Place the project folder inside:

C:\xampp\htdocs\

Step 3: Start XAMPP

Start the following services:

- Apache
- MySQL

Step 4: Create and Import Database

1. Open phpMyAdmin.
2. Create a database named "neurovault1".
3. Select the database.
4. Import the "neurovault1.sql" file from the project directory.

Step 5: Configure Database Connection

Update the database settings in "connect.php" according to your local environment.

Note: Change the port to match your MySQL configuration. The original development setup used port "3307".

Step 6: Install Dependencies

From the project directory, run:

composer install

Step 7: Configure Integrations

- Configure SMTP credentials for PHPMailer email functionality.
- Configure Razorpay test API credentials for online payment integration.
- Keep API keys and passwords outside publicly accessible source code.
- 
📚 Learning Outcomes

Through this project, we gained practical experience in:

- Core PHP and server-side development.
- MySQL database design and management.
- CRUD operations and database connectivity.
- Role-based authentication and session management.
- Multi-role application development.
- Email and payment gateway integration.
- Developing real-world workflow-based web applications.

NeuroVault – Bringing patient records and neurology department workflows into one centralized digital platform.

Developed as part of our academic learning journey at BMIIT, Uka Tarsadia University.
