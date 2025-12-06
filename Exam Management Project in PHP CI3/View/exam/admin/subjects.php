<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center">
            <h1>Manage Subjects</h1>
            <a href="<?php echo base_url('exam_admin/create_subject'); ?>" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Subject
            </a>
        </div>
        <p class="lead">Create and manage exam subjects/categories.</p>
    </div>
</div>

<?php if (empty($subjects)): ?>
    <div class="row">
        <div class="col-md-12">
            <div class="alert alert-info">
                <p>No subjects have been created yet.</p>
                <a href="<?php echo base_url('exam_admin/create_subject'); ?>" class="btn btn-primary">Create Your First Subject</a>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="row">
        <div class="col-md-12">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Created By</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subjects as $subject): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($subject->name); ?></td>
                                <td><?php echo htmlspecialchars($subject->description); ?></td>
                                <td><?php echo htmlspecialchars($subject->creator_name); ?></td>
                                <td>
                                    <?php if ($subject->is_active): ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="<?php echo base_url('exam_admin/edit_subject/' . $subject->id); ?>" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="<?php echo base_url('exam_admin/delete_subject/' . $subject->id); ?>" 
                                       class="btn btn-sm btn-danger confirm-delete">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                    <a href="<?php echo base_url('exam_admin/exams/' . $subject->id); ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-file-alt"></i> View Exams
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
<?php endif; ?>