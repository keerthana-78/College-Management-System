<?php
session_start();

$conn = new mysqli("localhost","root","","studentdb",3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// check if student logged in
if(!isset($_SESSION['regno'])){
    die("Student not logged in");
}

$regno = $_SESSION['regno']; 

// Fetch fees details
$sql = "SELECT * FROM student_fees_dues WHERE regno='$regno'";
$result = $conn->query($sql);

if($result && $result->num_rows > 0){
    $fees = $result->fetch_assoc();
}else{
    $fees = [];
}

// Fetch student details
$sql2 = "SELECT firstname, lastname, profile_course,year
         FROM student_details 
         WHERE regno='$regno'";

$result2 = $conn->query($sql2);

if($result2 && $result2->num_rows > 0){
    $student = $result2->fetch_assoc();
}else{
    $student = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>PPGIT Fees Management System - Academics</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../theme.css">
    <link rel="stylesheet" href="student_fees.css">
</head>

<body>
    <div class="app-container">
        <!-- Sidebar Navigation (Left Side)-->
        <aside class="sidebar clay-dark" id="sidebar">
            <div class="sidebar-header">
                <div class="sidebar-logo-container">
                    <img src="ppg logo main.jpeg" alt="Logo" class="sidebar-logo">
                    <h2>PPG Institute<br>of Technology</h2>
                </div>
                <button class="close-btn" id="closeSidebar">&times;</button>
            </div>
            <nav class="sidebar-nav">
                <a href="../student_dashboard/student_dashboard.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="3" width="7" height="9"></rect>
                        <rect x="14" y="3" width="7" height="5"></rect>
                        <rect x="14" y="12" width="7" height="9"></rect>
                        <rect x="3" y="16" width="7" height="5"></rect>
                    </svg>
                    Dashboard
                </a>
                <a href="../student_attendence/student_attendence.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                        <polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    Attendance
                </a>
                <a href="../student_timetable/student_timetable.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    Time Table
                </a>
                <a href="../student_fees/student_fees.php" class="nav-link active">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    Fees
                </a>
                <a href="../student_result/student_result.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <circle cx="12" cy="14" r="3"></circle>
                    </svg>
                    Result
                </a>
                <a href="../student_change_password/student_change_password.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                    Change Password
                </a>
                <a href="../student_leave_request/student_leave_request.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    Leave Request
                </a>
                <a href="../student_complaint/student_complaint.php" class="nav-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z">
                        </path>
                        <line x1="12" y1="9" x2="12" y2="13"></line>
                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                    </svg>
                    Complaint
                </a>
            </nav>
            <div class="sidebar-footer">
                <a href="../student_logout/student_logout.html" class="nav-link logout-link">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                        <polyline points="16 17 21 12 16 7"></polyline>
                        <line x1="21" y1="12" x2="9" y2="12"></line>
                    </svg>
                    Logout
                </a>
            </div>
        </aside>

        <div class="content-wrapper">
            <!-- Top Navigation Bar -->
            <nav class="top-bar">
                <button class="menu-trigger clay-btn-icon" id="menuBtn">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" y1="6" x2="20" y2="6"></line>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <line x1="4" y1="18" x2="20" y2="18"></line>
                    </svg>
                </button>
                <div class="top-bar-title">PPGIT Fees Management</div>
            </nav>

            <!-- Main Content Area -->
            <main class="main-container">

                <!-- Academics View -->
                <div id="academics-view" class="view">

                    <!-- Student Details Section -->
                    <div class="card">
                        <h3 class="card-header"><i class="fa-solid fa-user-graduate"></i> Student Details</h3>
                        <div class="info-list">
                            <div class="info-item">
                                <i class="fa-solid fa-user info-icon"></i>
                                <div class="info-content">
                                    <div class="info-label">Student Name</div>
                                    <div class="info-value"><?php echo $student['firstname']." ".$student['lastname']; ?></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fa-solid fa-id-card info-icon"></i>
                                <div class="info-content">
                                    <div class="info-label">Register Number</div>
                                    <div class="info-value"><?php echo $regno; ?></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fa-solid fa-building info-icon"></i>
                                <div class="info-content">
                                    <div class="info-label">Department</div>
                                    <div class="info-value"><?php echo $student['profile_course']; ?></div>
                                </div>
                            </div>
                            <div class="info-item">
                                <i class="fa-solid fa-calendar-alt info-icon"></i>
                                <div class="info-content">
                                    <div class="info-label">Year</div>
                                    <div class="info-value"><?php echo $student['year']; ?></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Fees Details Section -->
                    <div class="card">
                        <h3 class="card-header"><i class="fa-solid fa-file-invoice-dollar"></i> Fees Details</h3>

                        <div class="fee-row">
                            <span>Academic Fees</span>
                            <span class="fee-highlight">₹<?php echo $fees['academic_fees']; ?></span>
                        </div>
                        <div class="fee-row">
                            <span>Transport Fees</span>
                            <span class="fee-highlight">₹<?php echo $fees['transport_fees']; ?></span>
                        </div>
                        <div class="fee-row">
                            <span>Exam Fees</span>
                            <span class="fee-highlight">₹<?php echo $fees['exam_fees']; ?></span>
                        </div>
                        <div class="fee-row">
                            <span>Concession</span>
                            <span class="fee-positive">-₹<?php echo $fees['concession']; ?></span>
                        </div>
                        <div class="fee-row">
                            <span>Other Deductions</span>
                            <span class="fee-positive">-₹<?php echo $fees['other_deductions']; ?></span>
                        </div>

                        <div class="fee-total-container">
                            <div class="flex-between mb-2">
                                <span class="text-muted">Total Payable</span>
                                <span class="fee-highlight" style="font-size: 1.1rem;">₹<?php echo $fees['total_payable']; ?></span>
                            </div>
                            <div class="flex-between">
                                <span class="text-muted">Total Paid</span>
                                <span class="fee-positive">₹<?php echo $fees['total_paid']; ?></span>
                            </div>
                        </div>

                        <div class="fee-summary-row bg-danger-light">
                            <span>Fees Due</span>
                            <<span>₹<?php echo $fees['fees_due']; ?></span>
                        </div>
                    </div>

                    <!-- Paid Fees Section -->
                    <div class="card" style="border-left: 4px solid var(--success);">
                        <div class="flex-between mb-2">
                             <span class="text-muted" style="font-weight: 600;">Paid Fees</span>
                             <span class="badge badge-success">
                                 <?php echo ($fees['total_paid'] >= $fees['total_payable']) ? "PAID" : "PARTIAL"; ?>
                             </span>
                        </div>

                        <div style="font-size: 1.5rem; font-weight: 700; margin: 0.5rem 0;">
                            ₹<?php echo $fees['total_paid']; ?>
                        </div>

                        <div class="flex-between text-muted">
                           <span>
                               <i class="fa-regular fa-calendar"></i>
                               Last Paid: <?php echo date("d M Y", strtotime($fees['last_paid_date'])); ?>
                           </span>
                           <span>
                                Ref: <?php echo $fees['reference_no']; ?>
                           </span>
                        </div>

                        <hr style="border:none; border-top:1px dashed var(--border); margin: 15px 0;">

                        <button class="btn btn-outline">
                            <i class="fa-solid fa-file-invoice"></i> View Receipt
                        </button>
                    </div>

                    
                   <!-- Unpaid Fees Section -->
                   <div class="card" style="border-left: 4px solid var(--danger);">
                       <div class="flex-between mb-2">
                           <span class="text-muted" style="font-weight: 600;">Unpaid Fees</span>

                           <span class="badge badge-danger">
                               <?php echo ($fees['fees_due'] > 0) ? "PENDING" : "CLEARED"; ?>
                           </span>
                        </div>

                        <div style="font-size: 1.5rem; font-weight: 700; margin: 0.5rem 0;">
                             ₹<?php echo $fees['fees_due']; ?>
                        </div>

                        <div class="flex-between" style="color: var(--danger); font-weight: 500; font-size: 0.9rem;">
                            <span>
                                <i class="fa-solid fa-circle-exclamation"></i>
                                Due by <?php echo date("d M Y", strtotime($fees['due_date'])); ?>
                            </span>
                        </div>

                        <hr style="border:none; border-top:1px dashed var(--border); margin: 15px 0;">

                        <button class="btn btn-primary" onclick="openPaymentModal()">
                            <i class="fa-solid fa-credit-card"></i>
                            Pay Now (₹<?php echo $fees['fees_due']; ?>)
                        </button>
                    </div>

                </div>

            </main>

        </div> <!-- End content-wrapper -->
    </div> <!-- End app-container -->

    <!-- Payment Modal -->
    <div class="modal-overlay" id="paymentModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Select Payment Method</div>
                <button class="close-modal" onclick="closePaymentModal()"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="payment-amount-display">
                <div class="text-muted">Amount to Pay</div>
                <div class="amount">₹<?php echo $fees['fees_due']; ?></div>
            </div>

            <form class="payment-options" onsubmit="processPayment(event)">
                <label class="payment-option">
                    <input type="radio" name="payment_method" value="gpay" required>
                    <i class="fa-brands fa-google-pay" style="font-size: 2rem; margin-right: 12px; color: #4285F4;"></i>
                    <div class="payment-option-details">
                        <span class="payment-option-name">Google Pay</span>
                    </div>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="phonepe">
                    <!-- Placeholder icon for PhonePe -->
                    <div
                        style="width: 32px; height: 32px; background-color: #5f259f; color: white; display:flex; align-items:center; justify-content:center; border-radius: 50%; font-weight: bold; font-size: 0.8rem; margin-right: 12px; font-family: sans-serif;">
                        P</div>
                    <div class="payment-option-details">
                        <span class="payment-option-name">PhonePe</span>
                    </div>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="paytm">
                    <!-- Placeholder icon for Paytm -->
                    <div
                        style="width: 32px; height: 32px; background-color: #00B9F1; color: white; display:flex; align-items:center; justify-content:center; border-radius: 50%; font-weight: bold; font-size: 0.8rem; margin-right: 12px; font-family: sans-serif;">
                        P</div>
                    <div class="payment-option-details">
                        <span class="payment-option-name">Paytm</span>
                    </div>
                </label>

                <label class="payment-option">
                    <input type="radio" name="payment_method" value="card">
                    <i class="fa-regular fa-credit-card"
                        style="font-size: 1.5rem; margin-right: 12px; color: var(--text-muted); width: 32px; text-align: center;"></i>
                    <div class="payment-option-details">
                        <span class="payment-option-name">Credit / Debit Card</span>
                    </div>
                </label>

                <button type="submit" class="btn btn-primary" style="margin-top: 1rem;">Proceed to Pay</button>
            </form>
        </div>
    </div>

    <script src="student_fees.js"></script>
</body>

</html>