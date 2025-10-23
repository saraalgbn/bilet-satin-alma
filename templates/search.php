<?php
$pageTitle = __('search_trips');
require_once __DIR__ . '/header.php';

$trip = new Trip();
$availableCities = $trip->getAvailableCities();

// Get search parameters
$origin = $_GET['origin'] ?? '';
$destination = $_GET['destination'] ?? '';
$date = $_GET['date'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

// Search trips
$trips = $trip->searchTrips($origin, $destination, $date, $limit, $offset);
?>

<div class="search-header bg-light p-4 rounded mb-4">
    <h2><i class="fas fa-search me-2"></i><?php echo __('search_bus_trips'); ?></h2>
    
    <form method="GET" action="<?php echo route('search'); ?>" class="mt-3">
        <div class="row g-3">
            <div class="col-md-3">
                <label for="origin" class="form-label"><?php echo __('from'); ?></label>
                <select class="form-control select2-city" id="origin" name="origin">
                    <option value=""><?php echo __('origin_city'); ?></option>
                    <?php foreach ($availableCities as $city): ?>
                        <option value="<?php echo htmlspecialchars($city); ?>" <?php echo $origin === $city ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($city); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="destination" class="form-label"><?php echo __('to'); ?></label>
                <select class="form-control select2-city" id="destination" name="destination">
                    <option value=""><?php echo __('destination_city'); ?></option>
                    <?php foreach ($availableCities as $city): ?>
                        <option value="<?php echo htmlspecialchars($city); ?>" <?php echo $destination === $city ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($city); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="date" class="form-label"><?php echo __('travel_date'); ?></label>
                <input type="date" class="form-control" id="date" name="date" 
                       value="<?php echo htmlspecialchars($date); ?>" min="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search me-2"></i><?php echo __('search'); ?>
                </button>
                <a href="<?php echo route('search'); ?>" class="btn btn-outline-secondary ms-2">
                    <i class="fas fa-times"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<?php if (empty($trips)): ?>
    <div class="text-center py-5">
        <i class="fas fa-search fa-3x text-muted mb-3"></i>
        <h4><?php echo __('no_trips_found'); ?></h4>
        <p class="text-muted"><?php echo __('try_adjusting_search'); ?></p>
    </div>
<?php else: ?>
    <div class="trips-results">
        <h4 class="mb-3">
            <?php echo __('search_results'); ?> 
            <?php if ($origin || $destination || $date): ?>
                <small class="text-muted">
                    - <?php echo count($trips); ?> <?php echo __('trips_found'); ?>
                </small>
            <?php endif; ?>
        </h4>
        
        <?php foreach ($trips as $tripData): ?>
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h5 class="card-title mb-1">
                                <?php echo htmlspecialchars($tripData['origin']); ?> 
                                <i class="fas fa-arrow-right text-primary mx-2"></i>
                                <?php echo htmlspecialchars($tripData['destination']); ?>
                            </h5>
                            
                            <p class="text-muted mb-2">
                                <i class="fas fa-building me-1"></i>
                                <?php echo htmlspecialchars($tripData['company_name']); ?>
                                <?php if ($tripData['bus_number']): ?>
                                    | <i class="fas fa-bus me-1"></i>Bus: <?php echo htmlspecialchars($tripData['bus_number'] ?? ''); ?>
                                <?php endif; ?>
                            </p>
                            
                            <div class="trip-details">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar me-1"></i>
                                            <?php echo date('M j, Y', strtotime($tripData['departure_time'])); ?>
                                        </small>
                                    </div>
                                    <div class="col-sm-6">
                                        <small class="text-muted">
                                            <i class="fas fa-clock me-1"></i>
                                            <?php echo date('H:i', strtotime($tripData['departure_time'])); ?> - 
                                            <?php echo date('H:i', strtotime($tripData['arrival_time'])); ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                            
                            <?php if ($tripData['description']): ?>
                                <p class="card-text mt-2">
                                    <small class="text-muted"><?php echo htmlspecialchars($tripData['description'] ?? ''); ?></small>
                                </p>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col-md-4 text-md-end">
                            <div class="price-section mb-2">
                                <h4 class="text-primary mb-1">
                                    $<?php echo number_format($tripData['price'], 2); ?>
                                </h4>
                                <small class="text-muted">
                                    <i class="fas fa-chair me-1"></i>
                                    <?php echo $tripData['available_seats']; ?> <?php echo __('seats_available'); ?>
                                </small>
                            </div>
                            
                            <a href="<?php echo route('trip.details.fallback') . '?id=' . $tripData['id']; ?>" class="btn btn-primary">
                                <i class="fas fa-eye me-2"></i><?php echo __('view_details'); ?>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        
        <!-- Pagination -->
        <?php if (count($trips) === $limit): ?>
            <div class="d-flex justify-content-center mt-4">
                <nav aria-label="Search results pagination">
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>">
                                    <?php echo __('previous'); ?>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <li class="page-item active">
                            <span class="page-link"><?php echo $page; ?></span>
                        </li>
                        
                        <li class="page-item">
                            <a class="page-link" href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>">
                                <?php echo __('next'); ?>
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/footer.php'; ?>