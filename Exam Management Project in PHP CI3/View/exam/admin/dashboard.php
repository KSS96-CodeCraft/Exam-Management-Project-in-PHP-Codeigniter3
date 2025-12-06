<div class="row">
    <div class="col-md-12">
        <h1>Admin Dashboard</h1>
        <p class="lead">Welcome to the Exam Management System Admin Panel.</p>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="alert alert-info">
            <h5><i class="fas fa-user"></i> User View Available</h5>
            <p>You can switch to the user view to take exams and view your results.</p>
            <a href="<?php echo base_url('exam/dashboard'); ?>" class="btn btn-primary">Go to User Dashboard</a>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-4 mb-4">
        <div class="card admin-card">
            <div class="card-body text-center">
                <i class="fas fa-book fa-3x text-primary mb-3"></i>
                <h5>Manage Subjects</h5>
                <p>Create and manage exam subjects/categories.</p>
                <a href="<?php echo base_url('exam_admin/subjects'); ?>" class="btn btn-primary">Go to Subjects</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card admin-card">
            <div class="card-body text-center">
                <i class="fas fa-file-alt fa-3x text-success mb-3"></i>
                <h5>Manage Exams</h5>
                <p>Create and manage exams for subjects.</p>
                <a href="<?php echo base_url('exam_admin/exams'); ?>" class="btn btn-success">Go to Exams</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mb-4">
        <div class="card admin-card">
            <div class="card-body text-center">
                <i class="fas fa-question-circle fa-3x text-info mb-3"></i>
                <h5>Manage Questions</h5>
                <p>Create and manage questions for exams.</p>
                <a href="<?php echo base_url('exam_admin/exams'); ?>" class="btn btn-info">Go to Questions</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-info-circle"></i> Quick Instructions</h5>
            </div>
            <div class="card-body">
                <ol>
                    <li>Create subjects/categories for organizing exams</li>
                    <li>Create exams within subjects, setting duration and date ranges</li>
                    <li>Add questions to exams with multiple choice options</li>
                    <li>Mark the correct answer for each question</li>
                    <li>Monitor user performance through the system</li>
                </ol>
            </div>
        </div>
    </div>
</div>