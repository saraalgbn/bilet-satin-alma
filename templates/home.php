<?php
$pageTitle = "Welcome";

// Make auth available in template scope
global $auth;

require_once __DIR__ . '/header.php';

$trip = new Trip();
$recentTrips = $trip->searchTrips('', '', '', 6);
$availableCities = $trip->getAvailableCities();
?>

<div class="hero-section bg-primary text-white py-5 mb-5 rounded">
    <div class="container text-center">
        <h1 class="display-4"><i class="fas fa-bus me-3"></i><?php echo __('welcome'); ?></h1>
        <p class="lead"><?php echo __('book_tickets_easily'); ?></p>
        <a href="<?php echo route('search'); ?>" class="btn btn-light btn-lg mt-3">
            <i class="fas fa-search me-2"></i><?php echo __('search_trips'); ?>
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="search-form-container bg-light p-4 rounded mb-4">
            <h3 class="mb-3"><i class="fas fa-search me-2"></i><?php echo __('quick_search'); ?></h3>
            <form method="GET" action="<?php echo route('search'); ?>">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="origin" class="form-label"><?php echo __('from'); ?></label>
                        <select class="form-control select2-city" id="origin" name="origin">
                            <option value=""><?php echo __('origin_city'); ?></option>
                            <?php foreach ($availableCities as $city): ?>
                                <option value="<?php echo htmlspecialchars($city); ?>" <?php echo (isset($_GET['origin']) && $_GET['origin'] === $city) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($city); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="destination" class="form-label"><?php echo __('to'); ?></label>
                        <select class="form-control select2-city" id="destination" name="destination">
                            <option value=""><?php echo __('destination_city'); ?></option>
                            <?php foreach ($availableCities as $city): ?>
                                <option value="<?php echo htmlspecialchars($city); ?>" <?php echo (isset($_GET['destination']) && $_GET['destination'] === $city) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($city); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="date" class="form-label"><?php echo __('travel_date'); ?></label>
                        <input type="date" class="form-control" id="date" name="date" min="<?php echo date('Y-m-d'); ?>">
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i><?php echo __('search_trips'); ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
        
                <?php if (!empty($recentTrips)): ?>
            <h3 class="mb-3"><i class="fas fa-clock me-2"></i><?php echo __('upcoming_trips'); ?></h3>
            <div class="row">
                <?php foreach ($recentTrips as $tripData): ?>
                    <div class="col-md-6 mb-3">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title mb-1">
                                    <?php echo htmlspecialchars($tripData['origin']); ?> 
                                    <i class="fas fa-arrow-right text-primary mx-2"></i>
                                    <?php echo htmlspecialchars($tripData['destination']); ?>
                                </h5>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="fas fa-building me-1"></i>
                                        <?php echo htmlspecialchars($tripData['company_name']); ?>
                                    </small>
                                </p>
                                <p class="card-text">
                                    <i class="fas fa-calendar me-1"></i>
                                    <?php echo date('M j, Y', strtotime($tripData['departure_time'])); ?>
                                    <br>
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo date('H:i', strtotime($tripData['departure_time'])); ?> - 
                                    <?php echo date('H:i', strtotime($tripData['arrival_time'])); ?>
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="h5 text-primary mb-0">
                                        $<?php echo number_format($tripData['price'], 2); ?>
                                    </span>
                                    <a href="<?php echo route('trip.details.fallback') . '?id=' . $tripData['id']; ?>" class="btn btn-outline-primary btn-sm">
                                        <?php echo __('view_details'); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="col-lg-4">
        <div class="info-cards">
            <div class="card mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-shield-alt fa-3x text-primary mb-3"></i>
                    <h5><?php echo __('safe_secure'); ?></h5>
                    <p class="card-text"><?php echo __('safe_secure_desc'); ?></p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-clock fa-3x text-success mb-3"></i>
                    <h5><?php echo __('24_7_support'); ?></h5>
                    <p class="card-text"><?php echo __('24_7_support_desc'); ?></p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-body text-center">
                    <i class="fas fa-mobile-alt fa-3x text-info mb-3"></i>
                    <h5><?php echo __('easy_booking'); ?></h5>
                    <p class="card-text"><?php echo __('easy_booking_desc'); ?></p>
                </div>
            </div>
            
            <?php if (!$auth->isLoggedIn()): ?>
                <div class="card border-primary">
                    <div class="card-body text-center">
                        <h5 class="card-title text-primary"><?php echo __('new_user'); ?></h5>
                        <p class="card-text"><?php echo __('new_user_message'); ?></p>
                        <a href="<?php echo route('register'); ?>" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i><?php echo __('register_now'); ?>
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/footer.php'; ?>