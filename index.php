<?php
session_start();

$isLoggedIn = isset($_SESSION['user_id']) || isset($_SESSION['role']);

$dashboardLink = "login.php";
if(isset($_SESSION['role']))
{
    if($_SESSION['role'] == 'admin')
    {
        $dashboardLink = "admin_dashboard.php";
    }
    elseif($_SESSION['role'] == 'doctor')
    {
        $dashboardLink = "doctor_dashboard.php";
    }
    elseif($_SESSION['role'] == 'assistant_doctor')
    {
        $dashboardLink = "assistant_doctor_dashboard.php";
    }
    elseif($_SESSION['role'] == 'receptionist')
    {
        $dashboardLink = "receptionist_dashboard.php";
    }
}
?>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NeuroVault | Neurology Department Patient Record Management System</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="index_style.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span class="brand-icon"><i class="fa-solid fa-brain"></i></span>
                <span>NeuroVault</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#neuroVaultNav" aria-controls="neuroVaultNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="neuroVaultNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
                    <li class="nav-item"><a class="nav-link" href="#workflow">Workflow</a></li>
                    <li class="nav-item"><a class="nav-link" href="#roles">Department Roles</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <?php if ($isLoggedIn): ?>
                        <a href="<?= htmlspecialchars($dashboardLink) ?>" class="btn btn-nv-primary">
                            <i class="fa-solid fa-gauge-high me-1"></i> Open Dashboard
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-nv-primary">
                            <i class="fa-solid fa-right-to-bracket me-1"></i> Staff Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <header class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center gy-5">
                <div class="col-lg-7">
                    <span class="badge-department">
                        <i class="fa-solid fa-hospital-user"></i>Neurology Department Management System
                    </span>
                    <h1 class="hero-title">Manage Neurology Patient Records in One Place</h1>
                    <p class="hero-subtitle">
                        NeuroVault is a system designed to manage patient details, doctor consultations, medical history and billing in a neurology department.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#features" class="btn btn-nv-outline">
                            <i class="fa-solid fa-list-check me-1"></i> Explore Features
                        </a>
                        <a href="login.php" class="btn btn-nv-primary">
                            <i class="fa-solid fa-user-lock me-1"></i> Staff Login
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="clinical-panel">
                        <div class="panel-header">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">Department Overview</h6>
                                <small class="text-muted">Daily Activities</small>
                            </div>
                            <span class="status-indicator">
                                <span class="status-dot"></span>Department System
                            </span>
                        </div>

                        <div class="clinical-metric-card">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-hospital text-primary"></i>
                                <span class="small fw-semibold text-secondary">Department</span>
                            </div>
                            <span class="small fw-bold text-dark">Neurology</span>
                        </div>

                        <div class="clinical-metric-card">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-stethoscope text-primary"></i>
                                <span class="small fw-semibold text-secondary">Patient Vitals</span>
                            </div>
                            <span class="small fw-bold text-dark">BP, Pulse Rate</span>
                        </div>

                        <div class="clinical-metric-card">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-notes-medical text-primary"></i>
                                <span class="small fw-semibold text-secondary">Previous Consultations</span>
                            </div>
                            <span class="small fw-bold text-dark">Patient Records</span>
                        </div>

                        <div class="clinical-metric-card mb-0">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa-solid fa-shield-check text-primary"></i>
                                <span class="small fw-semibold text-secondary">User Roles</span>
                            </div>
                            <span class="small fw-bold text-dark">Staff Access</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section class="py-5" id="about">
        <div class="container py-4">
            <div class="row align-items-center gy-4">
                <div class="col-lg-6">
                    <div class="section-tag">ABOUT THE PROJECT</div>
                    <h2 class="section-title">Designed for Neurology</h2>
                    <p class="text-muted mb-3">
                        NeuroVault is a patient record management system developed for a neurology department. It helps staff manage patient information, doctor consultations, medical records and billing in one place
                    </p>
                    <p class="text-muted mb-0">
                        The system has separate access for administrators, doctors, assistant doctors and receptionists. Each role has different options to manage its daily tasks.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="p-4 bg-light rounded-3 border">
                        <h6 class="fw-bold text-dark mb-3">Main Objectives</h6>
                        <div class="benefit-item mb-2">
                            <i class="fa-solid fa-circle-check benefit-icon"></i>
                            <span class="small text-secondary">Keep patient information and medical records organized.</span>
                        </div>
                        <div class="benefit-item mb-2">
                            <i class="fa-solid fa-circle-check benefit-icon"></i>
                            <span class="small text-secondary">Store consultation details and previous visit records.</span>
                        </div>
                        <div class="benefit-item mb-2">
                            <i class="fa-solid fa-circle-check benefit-icon"></i>
                            <span class="small text-secondary">Record patient vitals before doctor consultations.</span>
                        </div>
                        <div class="benefit-item mb-2">
                            <i class="fa-solid fa-circle-check benefit-icon"></i>
                            <span class="small text-secondary">Manage billing and payment information.</span>
                        </div>
                        <div class="benefit-item mb-2">
                            <i class="fa-solid fa-circle-check benefit-icon"></i>
                            <span class="small text-secondary">Provide different access to staff according to their roles.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" id="features">
        <div class="container py-4">
            <div class="text-center">
                <div class="section-tag">MAIN FEATURES</div>
                <h2 class="section-title">Features of NeuroVault</h2>
                <p class="section-subtitle">
                    NeuroVault includes different modules to help manage patient details, medical records and daily department activities.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-address-card"></i>
                        </div>
                        <h3 class="feature-title">Patient Management</h3>
                        <p class="feature-desc">Add new patients, update their details and manage patient information.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-folder-open"></i>
                        </div>
                        <h3 class="feature-title">Electronic Medical Records</h3>
                        <p class="feature-desc">Store patient diagnoses, medical documents, test results and previous visit details.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-user-doctor"></i>
                        </div>
                        <h3 class="feature-title">Doctor Consultation</h3>
                        <p class="feature-desc">Doctors can record patient symptoms, observations, diagnoses and treatment details.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-heart-pulse"></i>
                        </div>
                        <h3 class="feature-title">Patient Vitals</h3>
                        <p class="feature-desc">Record and view blood pressure, pulse, temperature and blood sugar levels.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <h3 class="feature-title">Patient History</h3>
                        <p class="feature-desc">View previous visits, consultation details and medical records of patients.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-pills"></i>
                        </div>
                        <h3 class="feature-title">Prescription Management</h3>
                        <p class="feature-desc">Add and manage medicines and treatment instructions for patients.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-file-invoice-dollar"></i>
                        </div>
                        <h3 class="feature-title">Billing & Payments</h3>
                        <p class="feature-desc">Manage patient bills and payment records.</p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon-wrapper">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <h3 class="feature-title">Reports & Admin</h3>
                        <p class="feature-desc">Manage staff accounts and view department records and reports.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5" id="workflow">
        <div class="container py-4">
            <div class="text-center">
                <div class="section-tag">Neurovault Workflow</div>
                <h2 class="section-title">How NeuroVault Works</h2>
                <p class="section-subtitle">
                    The system follows a simple process to manage patient records and consultations.
                </p>
            </div>

            <div class="row g-3">
                <div class="col-md-6 col-lg">
                    <div class="workflow-card">
                        <div class="step-number">1</div>
                        <h6 class="fw-bold text-dark mb-1">Patient Registration</h6>
                        <p class="small text-muted mb-0">Receptionist adds patient details and creates a new patient record.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg">
                    <div class="workflow-card">
                        <div class="step-number">2</div>
                        <h6 class="fw-bold text-dark mb-1">Patient Vitals</h6>
                        <p class="small text-muted mb-0">Assistant doctor records blood pressure, pulse, temperature and other patient details</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg">
                    <div class="workflow-card">
                        <div class="step-number">3</div>
                        <h6 class="fw-bold text-dark mb-1">Doctor Consultation</h6>
                        <p class="small text-muted mb-0">Doctor checks the patient's history, examines the patient and records consultation details.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg">
                    <div class="workflow-card">
                        <div class="step-number">4</div>
                        <h6 class="fw-bold text-dark mb-1">Prescription</h6>
                        <p class="small text-muted mb-0">Doctor adds medicines and treatment instructions for the patient.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg">
                    <div class="workflow-card">
                        <div class="step-number">5</div>
                        <h6 class="fw-bold text-dark mb-1">Patient History</h6>
                        <p class="small text-muted mb-0">Consultation details and other records are saved for future visits.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 bg-light" id="roles">
        <div class="container py-4">
            <div class="text-center">
                <div class="section-tag">Department Staff</div>
                <h2 class="section-title">Authorized Staff Roles</h2>
                <p class="section-subtitle">
                    Each staff member has access to different features based on their role in the department.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="role-card">
                        <div class="role-header">
                            <span class="role-avatar"><i class="fa-solid fa-user-shield"></i></span>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">Admin</h5>
                                <small class="text-muted">System Management</small>
                            </div>
                        </div>
                        <p class="small text-muted mb-0">
                            Manages staff accounts, checks department activities, handles reports and manages system settings.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="role-card">
                        <div class="role-header">
                            <span class="role-avatar"><i class="fa-solid fa-stethoscope"></i></span>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">Doctor</h5>
                                <small class="text-muted">Patient Consultation</small>
                            </div>
                        </div>
                        <p class="small text-muted mb-0">
                            Views patient records, checks medical history, records consultation details and prescribes medicines.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="role-card">
                        <div class="role-header">
                            <span class="role-avatar"><i class="fa-solid fa-notes-medical"></i></span>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">Assistant Doctor</h5>
                                <small class="text-muted">Patient Care Support</small>
                            </div>
                        </div>
                        <p class="small text-muted mb-0">
                            Records patient vitals, adds initial observations and helps doctors during consultations.
                        </p>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3">
                    <div class="role-card">
                        <div class="role-header">
                            <span class="role-avatar"><i class="fa-solid fa-clipboard-user"></i></span>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">Receptionist</h5>
                                <small class="text-muted">Patient Registration & Billing</small>
                            </div>
                        </div>
                        <p class="small text-muted mb-0">
                            Registers new patients, manages appointments, handles bed allocation and processes patient bills.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer" id="contact">
        <div class="container">
            <div class="row gy-4 mb-4">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="brand-icon"><i class="fa-solid fa-brain"></i></span>
                        <span class="fw-bold fs-5 text-dark">NeuroVault</span>
                    </div>
                    <p class="text-muted small pe-lg-4">
                        A patient record management system designed for neurology departments to manage patient details, consultations, medical history and daily activities.
                    </p>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="footer-title">Navigation</h6>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#features">Features</a></li>
                        <li><a href="#workflow">Workflow</a></li>
                        <li><a href="#roles">Roles</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="footer-title">Portals</h6>
                    <ul class="footer-links">
                        <li><a href="login.php">Staff Login</a></li>
                        <li><a href="forgot_password.php">Account Recovery</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6 class="footer-title">System Contact</h6>
                    <ul class="footer-links">
                        <li><i class="fa-solid fa-hospital-user me-2 text-primary"></i> Neurology Department</li>
                        <li><i class="fa-solid fa-envelope me-2 text-primary"></i>neurovault_support@gmail.com</li>
                    </ul>
                </div>
            </div>

            <div class="pt-4 border-top text-center text-muted small">
                &copy; <?= date('Y') ?> NeuroVault | All rights reserved | Neurology Department Patient Record Management System.
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const navCollapse = document.getElementById('neuroVaultNav');
            const navToggler = document.querySelector('.navbar-toggler');

            if (!navCollapse || !navToggler) return;

            const navLinks = navCollapse.querySelectorAll('.nav-link, .btn');
            navLinks.forEach(function (link) {
                link.addEventListener('click', function () {
                    if (navCollapse.classList.contains('show')) {
                        const bsCollapse = bootstrap.Collapse.getInstance(navCollapse) || new bootstrap.Collapse(navCollapse);
                        bsCollapse.hide();
                    }
                });
            });

            document.addEventListener('click', function (event) {
                const isClickInsideMenu = navCollapse.contains(event.target);
                const isClickOnToggler = navToggler.contains(event.target);

                if (!isClickInsideMenu && !isClickOnToggler && navCollapse.classList.contains('show')) {
                    const bsCollapse = bootstrap.Collapse.getInstance(navCollapse) || new bootstrap.Collapse(navCollapse);
                    bsCollapse.hide();
                }
            });
        });
    </script>
</body>
</html>