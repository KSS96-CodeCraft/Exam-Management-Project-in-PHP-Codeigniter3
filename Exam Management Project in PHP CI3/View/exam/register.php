<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="text-center"><i class="fas fa-user-plus"></i> Register</h3>
            </div>
            <div class="card-body">
                <?php echo form_open('exam/register'); ?>
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="full_name" name="full_name" value="<?php echo set_value('full_name'); ?>" required>
                        <?php echo form_error('full_name', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo set_value('username'); ?>" required>
                        <?php echo form_error('username', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo set_value('email'); ?>" required>
                        <?php echo form_error('email', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <?php echo form_error('password', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                        <?php echo form_error('confirm_password', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Register</button>
                    </div>
                <?php echo form_close(); ?>
                
                <div class="text-center mt-3">
                    <p>Already have an account? <a href="<?php echo base_url('exam/login'); ?>">Login here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>