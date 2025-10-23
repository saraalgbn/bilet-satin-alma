<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token()) ?>">

    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Bus Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="/bilet-satin-alma/assets/css/style.css" rel="stylesheet">
</head>
<body>
    <?php global $auth; ?>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="<?php echo route('home'); ?>">
                <i class="fas fa-bus me-2"></i>Bus Tickets
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo route('home'); ?>">
                            <i class="fas fa-home me-1"></i><?php echo __('home'); ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo route('search'); ?>">
                            <i class="fas fa-search me-1"></i><?php echo __('search_trips'); ?>
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <!-- Language Switcher -->
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-globe me-1"></i>
                            <?php echo strtoupper(getCurrentLanguage()); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item <?php echo getCurrentLanguage() === 'en' ? 'active' : ''; ?>" href="#" onclick="switchLanguage('en'); return false;">🇬🇧 English</a></li>
                            <li><a class="dropdown-item <?php echo getCurrentLanguage() === 'tr' ? 'active' : ''; ?>" href="#" onclick="switchLanguage('tr'); return false;">🇹🇷 Türkçe</a></li>
                        </ul>
                    </li>
                    
                    <script>
                    function switchLanguage(lang) {
                        const url = new URL(window.location.href);
                        url.searchParams.set('lang', lang);
                        window.location.href = url.toString();
                    }
                    </script>
                    </li>
                    
                    <?php if ($auth->isLoggedIn()): ?>
                        <?php $currentUser = $auth->getCurrentUser(); ?>
                        
                        <?php if ($auth->hasRole(Config::ROLE_USER)): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo route('my.tickets'); ?>">
                                    <i class="fas fa-ticket-alt me-1"></i><?php echo __('my_tickets'); ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php if ($auth->hasRole(Config::ROLE_COMPANY_ADMIN)): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo route('company.admin'); ?>">
                                    <i class="fas fa-building me-1"></i><?php echo __('company_admin'); ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php if ($auth->hasRole(Config::ROLE_ADMIN)): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?php echo route('admin'); ?>">
                                    <i class="fas fa-cog me-1"></i><?php echo __('admin_panel'); ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-1"></i>
                                <?php echo htmlspecialchars($currentUser['first_name']); ?>
                                <?php if ($auth->hasRole(Config::ROLE_USER)): ?>
                                    <span class="badge bg-success ms-1">$<?php echo number_format($currentUser['virtual_credit'], 2); ?></span>
                                <?php endif; ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><h6 class="dropdown-header"><?php echo htmlspecialchars($currentUser['username']); ?></h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo route('logout'); ?>"><i class="fas fa-sign-out-alt me-1"></i><?php echo __('logout'); ?></a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo route('login'); ?>">
                                <i class="fas fa-sign-in-alt me-1"></i><?php echo __('login'); ?>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo route('register'); ?>">
                                <i class="fas fa-user-plus me-1"></i><?php echo __('register'); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <main class="container mt-4">