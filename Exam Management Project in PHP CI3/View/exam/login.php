<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="text-center"><i class="fas fa-sign-in-alt"></i> Login</h3>
            </div>
            <div class="card-body">
                <?php echo form_open('exam/login'); ?>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo set_value('username'); ?>" required>
                        <?php echo form_error('username', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                        <?php echo form_error('password', '<div class="text-danger">', '</div>'); ?>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Login</button>
                    </div>
                <?php echo form_close(); ?>
                
                <div class="text-center mt-3">
                    <p>Don't have an account? <a href="<?php echo base_url('exam/register'); ?>">Register here</a></p>
                </div>
            </div>
        </div>
    </div>
</div>