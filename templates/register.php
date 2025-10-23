<?php
$pageTitle = "Register";

// Make auth available in template scope
global $auth;

// Redirect if already logged in BEFORE including header
if ($auth->isLoggedIn()) {
    header('Location: /');
    exit;
}

require_once __DIR__ . '/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">
                    <i class="fas fa-user-plus me-2"></i><?php echo __('register'); ?>
                </h3>
                
                <div id="registerAlert" class="alert d-none" role="alert"></div>
                
                <form id="registerForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="first_name" class="form-label"><?php echo __('first_name'); ?></label>
                            <input type="text" class="form-control" id="first_name" name="first_name" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="last_name" class="form-label"><?php echo __('last_name'); ?></label>
                            <input type="text" class="form-control" id="last_name" name="last_name" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label"><?php echo __('username'); ?></label>
                        <input type="text" class="form-control" id="username" name="username" required minlength="3">
                        <div class="form-text">At least 3 characters long</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label"><?php echo __('email'); ?></label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label"><?php echo __('phone'); ?> (Optional)</label>
                        <input type="tel" class="form-control" id="phone" name="phone">
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label"><?php echo __('password'); ?></label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6">
                        <div class="form-text">At least 6 characters long</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="confirm_password" class="form-label"><?php echo __('confirm_password'); ?></label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                    </div>
                    
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the terms and conditions
                        </label>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-user-plus me-2"></i><?php echo __('register'); ?>
                    </button>
                </form>
                
                <hr>
                
                <div class="text-center">
                    <p class="mb-0"><?php echo __('already_have_account'); ?></p>
                    <a href="/login" class="btn btn-outline-primary">
                        <i class="fas fa-sign-in-alt me-2"></i><?php echo __('login_now'); ?>
                    </a>
                </div>
                
                <div class="mt-4 p-3 bg-light rounded">
                    <h6><i class="fas fa-gift me-2"></i>Registration Benefits:</h6>
                    <ul class="mb-0">
                        <li>Get $100 virtual credit instantly</li>
                        <li>Book and manage your tickets</li>
                        <li>Download PDF tickets</li>
                        <li>Cancel tickets with easy refunds</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const alertDiv = document.getElementById('registerAlert');
    const password = formData.get('password');
    const confirmPassword = formData.get('confirm_password');
    
    // Client-side validation
    if (password !== confirmPassword) {
        alertDiv.className = 'alert alert-danger';
        alertDiv.textContent = 'Passwords do not match';
        alertDiv.classList.remove('d-none');
        return;
    }
    
    try {
        const response = await fetch('<?php echo route('api.register'); ?>', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alertDiv.className = 'alert alert-success';
            alertDiv.textContent = 'Registration successful! You can now login.';
            alertDiv.classList.remove('d-none');
            
            // Redirect to login after 2 seconds
            setTimeout(() => {
                window.location.href = '<?php echo route('login'); ?>';
            }, 2000);
        } else {
            alertDiv.className = 'alert alert-danger';
            alertDiv.textContent = result.errors ? result.errors.join(', ') : 'Registration failed';
            alertDiv.classList.remove('d-none');
        }
    } catch (error) {
        alertDiv.className = 'alert alert-danger';
        alertDiv.textContent = '<?php echo __('an_error_occurred'); ?>';
        alertDiv.classList.remove('d-none');
    }
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>