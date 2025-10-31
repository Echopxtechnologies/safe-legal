<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<style>
/* Maroon Theme */
.maroon-gradient { background: linear-gradient(135deg, #801425 0%, #a61f33 100%); }
.maroon-color { color: #801425; }
.maroon-bg { background: #801425; }
.maroon-border { border-color: #801425; }

/* Welcome Banner */
.welcome-banner {
    background: linear-gradient(135deg, #801425 0%, #a61f33 100%);
    color: white;
    border-radius: 10px;
    padding: 30px;
    margin-bottom: 30px;
    box-shadow: 0 4px 10px rgba(128, 20, 37, 0.2);
}

.welcome-banner h2 {
    margin: 0 0 5px 0;
    font-size: 28px;
    font-weight: 700;
}

.welcome-banner p {
    margin: 0;
    opacity: 0.9;
}

/* Stat Cards */
.stat-card {
    background: white;
    border-radius: 10px;
    padding: 20px;
    text-align: center;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-left: 4px solid;
    margin-bottom: 20px;
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.stat-card i {
    font-size: 36px;
    margin-bottom: 10px;
}

.stat-card .label-text {
    font-size: 11px;
    text-transform: uppercase;
    color: #6c757d;
    font-weight: 600;
    margin-bottom: 5px;
}

.stat-card .value-text {
    font-size: 22px;
    font-weight: 700;
    margin: 5px 0;
}

.stat-card .sub-text {
    font-size: 11px;
    color: #6c757d;
}

.card-maroon { border-left-color: #801425; color: #801425; }
.card-success { border-left-color: #28a745; color: #28a745; }
.card-warning { border-left-color: #ffc107; color: #ffc107; }
.card-info { border-left-color: #17a2b8; color: #17a2b8; }

/* Course Timeline */
.timeline-box {
    background: white;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.timeline-box h3 {
    margin: 0 0 20px 0;
    color: #801425;
    font-size: 18px;
    font-weight: 700;
    border-bottom: 2px solid #801425;
    padding-bottom: 10px;
}

.timeline-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.timeline-item {
    text-align: center;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 3px solid;
}

.timeline-item.start { border-left-color: #28a745; }
.timeline-item.duration { border-left-color: #801425; }
.timeline-item.end { border-left-color: #ffc107; }
.timeline-item.remaining { border-left-color: #17a2b8; }

.timeline-item i {
    font-size: 32px;
    margin-bottom: 8px;
    display: block;
}

.timeline-item .label {
    font-size: 11px;
    text-transform: uppercase;
    color: #6c757d;
    font-weight: 600;
}

.timeline-item .value {
    font-size: 18px;
    font-weight: 700;
    color: #212529;
    margin: 5px 0;
}

.timeline-item .detail {
    font-size: 12px;
    color: #6c757d;
}

/* Quick Info */
.info-box {
    background: white;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 20px;
}

.info-box h4 {
    margin: 0 0 15px 0;
    color: #801425;
    font-size: 16px;
    font-weight: 700;
    border-bottom: 2px solid #801425;
    padding-bottom: 8px;
}

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #f1f1f1;
}

.info-row:last-child {
    border-bottom: none;
}

.info-row .label {
    font-weight: 600;
    color: #495057;
}

.info-row .value {
    color: #212529;
    font-weight: 500;
}

.badge-custom {
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
}

.badge-paid { background: #d4edda; color: #155724; }
.badge-unpaid { background: #fff3cd; color: #856404; }
.badge-active { background: #d4edda; color: #155724; }

/* Action Button */
.btn-view-profile {
    background: linear-gradient(135deg, #801425 0%, #a61f33 100%);
    color: white;
    padding: 12px 30px;
    border-radius: 8px;
    font-weight: 600;
    border: none;
    transition: all 0.3s;
    box-shadow: 0 3px 8px rgba(128, 20, 37, 0.3);
}

.btn-view-profile:hover {
    background: linear-gradient(135deg, #5a0d1a 0%, #801425 100%);
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(128, 20, 37, 0.4);
}
</style>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <div class="row">
        <div class="col-md-9">
            <h2><i class="fa fa-graduation-cap"></i> Welcome, <?php echo htmlspecialchars($student->student_name); ?>!</h2>
            <p>Registered on <?php echo date('d M Y', strtotime($student->created_at)); ?> • <?php echo $days_since_registration; ?> days with us</p>
        </div>
        <div class="col-md-3 text-right">
            <a href="<?php echo site_url('safelegalsolutions/safelegalsolutions_client/my_profile'); ?>" 
               class="btn btn-view-profile">
                <i class="fa fa-user"></i> View Full Profile
            </a>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row">
    <!-- Student ID -->
    <div class="col-md-3 col-sm-6">
        <div class="stat-card card-maroon">
            <i class="fa fa-id-card"></i>
            <div class="label-text">Student ID</div>
            <div class="value-text" style="font-family: monospace;">
                <?php echo !empty($student->unique_id) ? htmlspecialchars($student->unique_id) : 'N/A'; ?>
            </div>
        </div>
    </div>

    <!-- Payment Status -->
    <div class="col-md-3 col-sm-6">
        <div class="stat-card <?php echo ($student->payment_status == 'paid') ? 'card-success' : 'card-warning'; ?>">
            <i class="fa fa-credit-card"></i>
            <div class="label-text">Payment</div>
            <div class="value-text">
                <?php echo strtoupper($student->payment_status ?? 'PENDING'); ?>
            </div>
            <div class="sub-text">
                <?php echo isset($student->payment_percentage) ? $student->payment_percentage . '% Complete' : ''; ?>
            </div>
        </div>
    </div>

    <!-- Profile Completion -->
    <div class="col-md-3 col-sm-6">
        <div class="stat-card <?php echo ($student->profile_completion == 100) ? 'card-success' : 'card-warning'; ?>">
            <i class="fa fa-user-circle"></i>
            <div class="label-text">Profile</div>
            <div class="value-text">
                <?php echo $student->profile_completion; ?>%
            </div>
            <div class="sub-text">
                <?php echo ($student->profile_completion == 100) ? 'Complete' : 'Incomplete'; ?>
            </div>
        </div>
    </div>

    <!-- Account Status -->
    <div class="col-md-3 col-sm-6">
        <div class="stat-card card-info">
            <i class="fa fa-check-circle"></i>
            <div class="label-text">Status</div>
            <div class="value-text" style="font-size: 16px;">
                <?php 
                $status_display = [
                    'draft' => 'Draft',
                    'pending_review' => 'Under Review',
                    'approved' => 'Approved',
                    'active' => 'Active',
                    'locked' => 'Verified'
                ];
                echo $status_display[$student->status] ?? ucfirst($student->status);
                ?>
            </div>
            <?php if ($student->is_locked == 1): ?>
            <div class="sub-text"><i class="fa fa-lock"></i> Locked</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Course Timeline (If Enrolled) -->
<?php if ($enrollment): ?>
<div class="timeline-box">
    <h3><i class="fa fa-calendar"></i> Course Timeline</h3>
    <div class="timeline-grid">
        <!-- Start Date -->
        <div class="timeline-item start">
            <i class="fa fa-play-circle" style="color: #28a745;"></i>
            <div class="label">Start Date</div>
            <div class="value"><?php echo date('d M Y', strtotime($enrollment->start_date)); ?></div>
            <div class="detail"><?php echo date('l', strtotime($enrollment->start_date)); ?></div>
        </div>

        <!-- Duration -->
        <div class="timeline-item duration">
            <i class="fa fa-clock-o" style="color: #801425;"></i>
            <div class="label">Duration</div>
            <div class="value"><?php echo $enrollment->duration_months; ?> Months</div>
            <div class="detail">Full Course</div>
        </div>

        <!-- End Date -->
        <div class="timeline-item end">
            <i class="fa fa-flag-checkered" style="color: #ffc107;"></i>
            <div class="label">End Date</div>
            <div class="value"><?php echo date('d M Y', strtotime($enrollment->end_date)); ?></div>
            <div class="detail"><?php echo date('l', strtotime($enrollment->end_date)); ?></div>
        </div>

        <!-- Remaining -->
        <div class="timeline-item remaining">
            <i class="fa fa-hourglass-half" style="color: #17a2b8;"></i>
            <div class="label">Time Left</div>
            <div class="value">
                <?php echo ($days_until_end > 0) ? $days_until_end . ' Days' : 'Completed'; ?>
            </div>
            <div class="detail">
                <?php echo ($days_until_end > 0) ? 'Remaining' : 'Course Ended'; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Quick Info Grid -->
<div class="row">
    <!-- Assigned To -->
    <div class="col-md-6">
        <div class="info-box">
            <h4><i class="fa fa-user-circle-o"></i> Assigned To</h4>
            <div class="info-row">
                <span class="label"><i class="fa fa-building"></i> Office</span>
                <span class="value"><?php echo htmlspecialchars($branch->branch_name); ?></span>
            </div>
            <?php if (!empty($branch->location)): ?>
            <div class="info-row">
                <span class="label"><i class="fa fa-map-marker"></i> Location</span>
                <span class="value"><?php echo htmlspecialchars($branch->location); ?></span>
            </div>
            <?php endif; ?>
            <?php if (!empty($branch->contact_phone)): ?>
            <div class="info-row">
                <span class="label"><i class="fa fa-phone"></i> Contact</span>
                <span class="value">
                    <a href="tel:<?php echo $branch->contact_phone; ?>"><?php echo htmlspecialchars($branch->contact_phone); ?></a>
                </span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Package Info -->
    <div class="col-md-6">
        <div class="info-box">
            <h4><i class="fa fa-shopping-cart"></i> Package Details</h4>
            <?php if ($item): ?>
            <div class="info-row">
                <span class="label"><i class="fa fa-cube"></i> Package</span>
                <span class="value"><?php echo htmlspecialchars($item->item_name); ?></span>
            </div>
            <div class="info-row">
                <span class="label"><i class="fa fa-tag"></i> Code</span>
                <span class="value"><code><?php echo htmlspecialchars($item->item_code); ?></code></span>
            </div>
            <div class="info-row">
                <span class="label"><i class="fa fa-rupee"></i> Price</span>
                <span class="value" style="color: #28a745; font-weight: 700;">
                    ₹<?php echo number_format($item->total_price, 2); ?>
                </span>
            </div>
            <?php else: ?>
            <p class="text-muted">No package information available.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Key Academic Info -->
<div class="row">
    <div class="col-md-12">
        <div class="info-box">
            <h4><i class="fa fa-graduation-cap"></i> Academic Information</h4>
            <div class="row">
                <?php if (!empty($student->country_name)): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="info-row">
                        <span class="label"><i class="fa fa-globe"></i> Country</span>
                        <span class="value"><?php echo htmlspecialchars($student->country_name); ?></span>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($student->university_name)): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="info-row">
                        <span class="label"><i class="fa fa-university"></i> University</span>
                        <span class="value"><?php echo htmlspecialchars($student->university_name); ?></span>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if (!empty($student->course_program)): ?>
                <div class="col-md-3 col-sm-6">
                    <div class="info-row">
                        <span class="label"><i class="fa fa-book"></i> Course</span>
                        <span class="value"><?php echo htmlspecialchars($student->course_program); ?></span>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="col-md-3 col-sm-6">
                    <div class="info-row">
                        <span class="label"><i class="fa fa-passport"></i> Passport</span>
                        <span class="value"><code><?php echo htmlspecialchars($student->passport_number); ?></code></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>