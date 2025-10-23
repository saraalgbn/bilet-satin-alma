<?php
$pageTitle = "Page Not Found";
require_once __DIR__ . '/header.php';
?>

<div class="text-center py-5">
    <div class="mb-4">
        <i class="fas fa-exclamation-triangle fa-5x text-warning"></i>
    </div>
    
    <h1 class="display-4 mb-3">404</h1>
    <h2 class="mb-3"><?php echo __('404_title'); ?></h2>
    <p class="lead text-muted mb-4">
        <?php echo __('404_message'); ?>
    </p>
    
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="d-grid gap-2">
                <a href="<?php echo route('home'); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-home me-2"></i><?php echo __('go_home'); ?>
                </a>
                <a href="<?php echo route('search'); ?>" class="btn btn-outline-primary">
                    <i class="fas fa-search me-2"></i><?php echo __('search_trips'); ?>
                </a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>