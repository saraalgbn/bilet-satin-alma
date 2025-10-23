<?php
$pageTitle = "Login";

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
    <div class="col-md-6 col-lg-4">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">
                    <i class="fas fa-sign-in-alt me-2"></i><?php echo __('login'); ?>
                </h3>
                
                <div id="loginAlert" class="alert alert-danger d-none" role="alert"></div>
                
                <form id="loginForm">
                    <div class="mb-3">
                        <label for="username" class="form-label"><?php echo __('username_or_email'); ?></label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label"><?php echo __('password'); ?></label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100" id="loginBtn">
                        <i class="fas fa-sign-in-alt me-2"></i><?php echo __('login'); ?>
                    </button>
                </form>
                
                <hr>
                
                <div class="text-center">
                    <p class="mb-0"><?php echo __('dont_have_account'); ?></p>
                    <a href="<?php echo route('register'); ?>" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus me-2"></i><?php echo __('register_now'); ?>
                    </a>
                </div>
                
                <div class="mt-4">
                    <h6><?php echo __('demo_accounts'); ?>:</h6>
                    <small class="text-muted">
                        <strong><?php echo __('admin'); ?>:</strong> admin / admin123<br>
                        <strong><?php echo __('company_admin'); ?>:</strong> metro_admin / company123<br>
                        <strong><?php echo __('user'); ?>:</strong> testuser / user123
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('loginForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const alertDiv = document.getElementById('loginAlert');
    const loginBtn = document.getElementById('loginBtn');
    const originalBtnText = loginBtn.innerHTML;
    
    // Hide any previous alerts
    alertDiv.classList.add('d-none');
    
    // Show loading state
    loginBtn.disabled = true;
    loginBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span><?php echo __('logging_in'); ?>';
    
    try {
        const response = await fetch('<?php echo route('api.login'); ?>', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Show success message
            loginBtn.innerHTML = '<i class="fas fa-check me-2"></i><?php echo __('success_redirecting'); ?>';
            loginBtn.classList.remove('btn-primary');
            loginBtn.classList.add('btn-success');
            
            // Redirect after short delay
            setTimeout(() => {
                window.location.href = '<?php echo route('home'); ?>';
            }, 500);
        } else {
            // Show error
            alertDiv.textContent = result.error || '<?php echo __('login_failed'); ?>';
            alertDiv.classList.remove('d-none');
            
            // Reset button
            loginBtn.disabled = false;
            loginBtn.innerHTML = originalBtnText;
        }
    } catch (error) {
        // Show error
        alertDiv.textContent = '<?php echo __('an_error_occurred'); ?>';
        alertDiv.classList.remove('d-none');
        
        // Reset button
        loginBtn.disabled = false;
        loginBtn.innerHTML = originalBtnText;
    }
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>