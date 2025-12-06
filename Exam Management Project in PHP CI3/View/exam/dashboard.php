<div class="row">
    <div class="col-md-12">
        <h1>Welcome to Exam Management System</h1>
        <p class="lead">Hello, <?php echo $this->session->userdata('full_name'); ?>! Welcome to the exam management system.</p>
    </div>
</div>

<?php if ($this->session->userdata('role') == 'admin'): ?>
<div class="row mt-4">
    <div class="col-md-12">
        <div class="alert alert-info">
            <h5><i class="fas fa-user-shield"></i> Admin Privileges Detected</h5>
            <p>You have administrative privileges. You can access the admin panel to manage subjects, exams, and questions.</p>
            <a href="<?php echo base_url('exam_admin/adminpanel'); ?>" class="btn btn-primary">Go to Admin Panel</a>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card exam-card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-book"></i> Browse Subjects</h5>
                <p class="card-text">View all available subjects and their exams.</p>
                <a href="<?php echo base_url('exam/subjects'); ?>" class="btn btn-primary">View Subjects</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card exam-card">
            <div class="card-body">
                <h5 class="card-title"><i class="fas fa-chart-bar"></i> My Results</h5>
                <p class="card-text">Check your previous exam results and performance.</p>
                <a href="<?php echo base_url('exam/results'); ?>" class="btn btn-primary">View Results</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-search"></i> Find Exam Result</h5>
            </div>
            <div class="card-body">
                <p>Enter your exam ID to view your results:</p>
                <form action="<?php echo base_url('exam/search'); ?>" method="post">
                    <div class="input-group">
                        <input type="text" class="form-control" name="exam_id" placeholder="Enter Exam ID (e.g., EXAM_123456)" required>
                        <button class="btn btn-outline-secondary" type="submit">Search</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> How to Use This System</h5>
            </div>
            <div class="card-body">
                <ol>
                    <li>Browse subjects and select the one you're interested in</li>
                    <li>Choose an available exam from the list</li>
                    <li>Start the exam and answer all questions</li>
                    <li>Submit your answers when finished</li>
                    <li>View your results immediately after submission</li>
                </ol>
            </div>
        </div>
    </div>
</div>