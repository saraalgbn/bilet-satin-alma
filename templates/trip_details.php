<?php
$pageTitle = "Trip Details";

// Make auth available in template scope
global $auth;

// Validate trip ID and redirect if invalid BEFORE including header
$tripId = intval($_ROUTE_PARAMS['id'] ?? $_GET['id'] ?? 0);
if (!$tripId) {
    header('Location: /search');
    exit;
}

$trip = new Trip();
$tripData = $trip->getTripById($tripId);

if (!$tripData) {
    header('Location: /search');
    exit;
}

require_once __DIR__ . '/header.php';

$availableSeats = $trip->getAvailableSeats($tripId);
$bookedSeats = $trip->getBookedSeats($tripId);
?>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">
                    <i class="fas fa-route me-2"></i>
                    <?php echo htmlspecialchars($tripData['origin']); ?> 
                    <i class="fas fa-arrow-right text-primary mx-2"></i>
                    <?php echo htmlspecialchars($tripData['destination']); ?>
                </h3>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5><i class="fas fa-building me-2"></i><?php echo __('company_information'); ?></h5>
                        <p class="mb-1"><strong><?php echo __('name'); ?>:</strong> <?php echo htmlspecialchars($tripData['company_name']); ?></p>
                        <p class="mb-1"><strong><?php echo __('email'); ?>:</strong> <?php echo htmlspecialchars($tripData['company_email'] ?? ''); ?></p>
                        <p class="mb-1"><strong><?php echo __('phone'); ?>:</strong> <?php echo htmlspecialchars($tripData['company_phone'] ?? ''); ?></p>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-info-circle me-2"></i><?php echo __('trip_information'); ?></h5>
                        <p class="mb-1"><strong><?php echo __('bus_number'); ?>:</strong> <?php echo htmlspecialchars($tripData['bus_number'] ?? ''); ?></p>
                        <p class="mb-1"><strong><?php echo __('total_seats'); ?>:</strong> <?php echo $tripData['total_seats']; ?></p>
                        <p class="mb-1"><strong><?php echo __('available_seats'); ?>:</strong> <?php echo count($availableSeats); ?></p>
                    </div>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5><i class="fas fa-clock me-2"></i><?php echo __('schedule'); ?></h5>
                        <div class="schedule-item mb-3">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong><?php echo __('departure'); ?></strong><br>
                                    <span class="text-muted"><?php echo htmlspecialchars($tripData['origin']); ?></span>
                                </div>
                                <div class="text-end">
                                    <?php echo date('M j, Y', strtotime($tripData['departure_time'])); ?><br>
                                    <strong><?php echo date('H:i', strtotime($tripData['departure_time'])); ?></strong>
                                </div>
                            </div>
                        </div>
                        <div class="schedule-item">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <strong><?php echo __('arrival'); ?></strong><br>
                                    <span class="text-muted"><?php echo htmlspecialchars($tripData['destination']); ?></span>
                                </div>
                                <div class="text-end">
                                    <?php echo date('M j, Y', strtotime($tripData['arrival_time'])); ?><br>
                                    <strong><?php echo date('H:i', strtotime($tripData['arrival_time'])); ?></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5><i class="fas fa-dollar-sign me-2"></i><?php echo __('pricing'); ?></h5>
                        <div class="price-display">
                            <h2 class="text-primary">$<?php echo number_format($tripData['price'], 2); ?></h2>
                            <p class="text-muted"><?php echo __('per_seat'); ?></p>
                        </div>
                    </div>
                </div>
                
                <?php if ($tripData['description']): ?>
                    <div class="mb-4">
                        <h5><i class="fas fa-file-alt me-2"></i><?php echo __('description'); ?></h5>
                        <p><?php echo htmlspecialchars($tripData['description'] ?? ''); ?></p>
                    </div>
                <?php endif; ?>
                
                <!-- Seat Map -->
                <div class="seat-map mb-4">
                    <h5><i class="fas fa-chair me-2"></i><?php echo __('select_seat'); ?></h5>
                    <div class="seat-legend mb-3">
                        <span class="seat-legend-item">
                            <span class="seat available"></span> <?php echo __('available'); ?>
                        </span>
                        <span class="seat-legend-item">
                            <span class="seat booked"></span> <?php echo __('booked'); ?>
                        </span>
                        <span class="seat-legend-item">
                            <span class="seat selected"></span> <?php echo __('selected'); ?>
                        </span>
                    </div>
                    
                    <div class="bus-layout">
                        <div class="bus-front mb-3 text-center">
                            <i class="fas fa-steering-wheel"></i> <?php echo __('driver'); ?>
                        </div>
                        
                        <div class="seats-container">
                            <?php for ($i = 1; $i <= $tripData['total_seats']; $i++): ?>
                                <?php 
                                $isBooked = in_array($i, $bookedSeats);
                                $seatClass = $isBooked ? 'seat booked' : 'seat available';
                                ?>
                                <div class="<?php echo $seatClass; ?>" 
                                     data-seat="<?php echo $i; ?>"
                                     <?php echo $isBooked ? 'title="Seat is booked"' : 'title="Click to select"'; ?>>
                                    <?php echo $i; ?>
                                </div>
                                
                                <?php if ($i % 4 == 0): ?>
                                    <div class="seat-row-break"></div>
                                <?php elseif ($i % 2 == 0): ?>
                                    <div class="seat-aisle"></div>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="booking-card card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-ticket-alt me-2"></i><?php echo __('book_your_ticket'); ?></h5>
            </div>
            <div class="card-body">
                <?php if (!$auth->isLoggedIn()): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Ready to book this trip?</strong> Create an account or login to secure your seat instantly.
                    </div>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-success btn-lg" onclick="window.location.href='<?php echo route('register'); ?>'">
                            <i class="fas fa-user-plus me-2"></i>Create Account & Take This Trip
                        </button>
                        <button type="button" class="btn btn-primary btn-lg" onclick="window.location.href='<?php echo route('login'); ?>'">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Take This Trip
                        </button>
                    </div>
                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            <i class="fas fa-lock me-1"></i>Secure booking • Instant confirmation • Free cancellation
                        </small>
                    </div>
                <?php elseif (!$auth->hasRole(Config::ROLE_USER)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Only registered users can book tickets. Please contact support if you need assistance.
                    </div>
                <?php else: ?>
                    <?php $currentUser = $auth->getCurrentUser(); ?>
                    
                    <div class="booking-summary">
                        <div class="user-credit mb-3 p-3 bg-light rounded">
                            <div class="d-flex justify-content-between align-items-center">
                                <span><strong><?php echo __('your_credit'); ?>:</strong></span>
                                <span class="text-success h5 mb-0">$<?php echo number_format($currentUser['virtual_credit'], 2); ?></span>
                            </div>
                        </div>
                        
                        <div id="bookingAlert" class="alert d-none" role="alert"></div>
                        
                        <form id="bookingForm">
                            <input type="hidden" id="tripId" value="<?php echo $tripData['id']; ?>">
                            
                            <div class="mb-3">
                                <label class="form-label"><i class="fas fa-chair me-1"></i><?php echo __('selected_seat'); ?></label>
                                <input type="text" class="form-control form-control-lg" id="selectedSeat" readonly placeholder="<?php echo __('select_a_seat'); ?>">
                                <input type="hidden" id="seatNumber">
                            </div>
                            
                            <div class="mb-3">
                                <label for="couponCode" class="form-label"><i class="fas fa-tags me-1"></i><?php echo __('coupon_code_optional'); ?></label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="couponCode" placeholder="<?php echo __('enter_coupon_code'); ?>">
                                    <button type="button" class="btn btn-outline-secondary" id="applyCoupon">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="price-breakdown mb-3 p-3 border rounded">
                                <div class="d-flex justify-content-between mb-2">
                                    <span><?php echo __('original_price'); ?>:</span>
                                    <span>$<span id="originalPrice"><?php echo number_format($tripData['price'], 2); ?></span></span>
                                </div>
                                <div class="d-flex justify-content-between text-success mb-2" id="discountRow" style="display: none;">
                                    <span><?php echo __('discount'); ?>:</span>
                                    <span>-$<span id="discountAmount">0.00</span></span>
                                </div>
                                <hr class="my-2">
                                <div class="d-flex justify-content-between h5 mb-0">
                                    <span><?php echo __('total_label'); ?>:</span>
                                    <span class="text-primary">$<span id="finalPrice"><?php echo number_format($tripData['price'], 2); ?></span></span>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-success w-100 btn-lg fw-bold" id="bookButton" disabled>
                                <i class="fas fa-bus me-2"></i>Take This Trip
                            </button>
                            <div class="text-center mt-2">
                                <small class="text-muted">Select a seat above to continue</small>
                            </div>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-body">
                <h6><i class="fas fa-info-circle me-2"></i><?php echo __('booking_information'); ?></h6>
                <ul class="list-unstyled small">
                    <li><i class="fas fa-check text-success me-1"></i> Instant confirmation</li>
                    <li><i class="fas fa-check text-success me-1"></i> Free cancellation (1+ hours before departure)</li>
                    <li><i class="fas fa-check text-success me-1"></i> Download PDF tickets</li>
                    <li><i class="fas fa-check text-success me-1"></i> Virtual credit payment</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
.seat-map {
    background-color: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
}

.seat-legend {
    display: flex;
    gap: 15px;
    margin-bottom: 15px;
}

.seat-legend-item {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 14px;
}

.bus-layout {
    max-width: 300px;
    margin: 0 auto;
}

.seats-container {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 5px;
    justify-items: center;
}

.seat {
    width: 35px;
    height: 35px;
    border: 2px solid #dee2e6;
    border-radius: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    transition: all 0.3s;
}

.seat.available {
    background-color: #e9ecef;
    border-color: #28a745;
}

.seat.available:hover {
    background-color: #28a745;
    color: white;
}

.seat.booked {
    background-color: #dc3545;
    color: white;
    cursor: not-allowed;
}

.seat.selected {
    background-color: #007bff;
    color: white;
    border-color: #0056b3;
}

.seat-aisle {
    width: 20px;
}

.seat-row-break {
    grid-column: 1 / -1;
    height: 10px;
}

.bus-front {
    border: 2px solid #dee2e6;
    padding: 10px;
    border-radius: 5px;
    background-color: #f8f9fa;
}
</style>

<script>
let selectedSeat = null;
let originalPrice = <?php echo $tripData['price']; ?>;
let discountAmount = 0;

// Seat selection
document.querySelectorAll('.seat.available').forEach(seat => {
    seat.addEventListener('click', function() {
        // Remove previous selection
        document.querySelectorAll('.seat.selected').forEach(s => {
            s.classList.remove('selected');
            s.classList.add('available');
        });
        
        // Select new seat
        this.classList.remove('available');
        this.classList.add('selected');
        
        selectedSeat = this.dataset.seat;
        document.getElementById('selectedSeat').value = `Seat ${selectedSeat}`;
        document.getElementById('seatNumber').value = selectedSeat;
        document.getElementById('bookButton').disabled = false;
    });
});

// Apply coupon
document.getElementById('applyCoupon').addEventListener('click', async function() {
    const couponCode = document.getElementById('couponCode').value.trim();
    
    if (!couponCode) {
        return;
    }
    
    try {
        const response = await fetch('<?php echo route('api.apply.coupon'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                coupon_code: couponCode,
                price: originalPrice
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            discountAmount = result.discount;
            document.getElementById('discountAmount').textContent = discountAmount.toFixed(2);
            document.getElementById('finalPrice').textContent = (originalPrice - discountAmount).toFixed(2);
            document.getElementById('discountRow').style.display = 'flex';
            
            showAlert('<?php echo __('coupon_applied_successfully'); ?>', 'success');
        } else {
            showAlert(result.error, 'danger');
        }
    } catch (error) {
        showAlert('<?php echo __('error_applying_coupon'); ?>', 'danger');
    }
});

// Book ticket
document.getElementById('bookingForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    if (!selectedSeat) {
        showAlert('<?php echo __('please_select_seat'); ?>', 'warning');
        return;
    }
    
    const bookButton = document.getElementById('bookButton');
    const originalText = bookButton.innerHTML;
    bookButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Booking...';
    bookButton.disabled = true;
    
    try {
        const response = await fetch('<?php echo route('api.book.ticket'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                trip_id: document.getElementById('tripId').value,
                seat_number: selectedSeat,
                coupon_code: document.getElementById('couponCode').value
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert(`<?php echo __('ticket_booked_successfully'); ?> ${result.booking_reference}`, 'success');
            
            // Redirect to my tickets after 3 seconds
            setTimeout(() => {
                window.location.href = '<?php echo route('my.tickets'); ?>';
            }, 3000);
        } else {
            showAlert(result.error, 'danger');
            bookButton.innerHTML = originalText;
            bookButton.disabled = false;
        }
    } catch (error) {
        showAlert('<?php echo __('booking_failed_try_again'); ?>', 'danger');
        bookButton.innerHTML = originalText;
        bookButton.disabled = false;
    }
});

function showAlert(message, type) {
    const alertDiv = document.getElementById('bookingAlert');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.classList.remove('d-none');
    
    // Auto-hide success messages
    if (type === 'success') {
        setTimeout(() => {
            alertDiv.classList.add('d-none');
        }, 5000);
    }
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>