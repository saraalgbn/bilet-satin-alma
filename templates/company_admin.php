<?php
$pageTitle = "Company Admin Panel";
require_once __DIR__ . '/header.php';

$currentUser = $auth->getCurrentUser();
$trip = new Trip();
$companyTrips = $trip->getTripsByCompany($currentUser['company_id']);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-building me-2"></i>Company Admin Panel</h2>
    <div>
        <span class="badge bg-info fs-6 me-2"><?php echo htmlspecialchars($currentUser['company_name'] ?? 'Unknown Company'); ?></span>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTripModal">
            <i class="fas fa-plus me-2"></i>Add New Trip
        </button>
    </div>
</div>

<div id="adminAlert" class="alert d-none" role="alert"></div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo count($companyTrips); ?></h4>
                        <p class="mb-0"><?php echo __('total_trips'); ?></p>
                    </div>
                    <div>
                        <i class="fas fa-route fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo count(array_filter($companyTrips, fn($t) => strtotime($t['departure_time']) > time())); ?></h4>
                        <p class="mb-0">Upcoming Trips</p>
                    </div>
                    <div>
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo array_sum(array_column($companyTrips, 'total_seats')); ?></h4>
                        <p class="mb-0"><?php echo __('total_seats'); ?></p>
                    </div>
                    <div>
                        <i class="fas fa-chair fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo array_sum(array_column($companyTrips, 'available_seats')); ?></h4>
                        <p class="mb-0"><?php echo __('available_seats'); ?></p>
                    </div>
                    <div>
                        <i class="fas fa-chair fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Trips Table -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-list me-2"></i><?php echo __('manage_trips'); ?></h5>
    </div>
    <div class="card-body">
        <?php if (empty($companyTrips)): ?>
            <div class="text-center py-4">
                <i class="fas fa-route fa-3x text-muted mb-3"></i>
                <h5>No trips found</h5>
                <p class="text-muted">Start by adding your first trip.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><?php echo __('route'); ?></th>
                            <th><?php echo __('departure'); ?></th>
                            <th><?php echo __('arrival'); ?></th>
                            <th><?php echo __('price'); ?></th>
                            <th><?php echo __('seats'); ?></th>
                            <th><?php echo __('bus_number_short'); ?></th>
                            <th><?php echo __('status'); ?></th>
                            <th><?php echo __('actions'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($companyTrips as $tripData): ?>
                            <?php
                            $isUpcoming = strtotime($tripData['departure_time']) > time();
                            $statusClass = $isUpcoming ? 'success' : 'secondary';
                            $statusText = $isUpcoming ? __('upcoming') : __('past');
                            ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($tripData['origin'] ?? ''); ?></strong><br>
                                    <small class="text-muted"><?php echo __('to'); ?> <?php echo htmlspecialchars($tripData['destination'] ?? ''); ?></small>
                                </td>
                                <td>
                                    <?php echo date('M j, Y', strtotime($tripData['departure_time'])); ?><br>
                                    <small class="text-muted"><?php echo date('H:i', strtotime($tripData['departure_time'])); ?></small>
                                </td>
                                <td>
                                    <?php echo date('M j, Y', strtotime($tripData['arrival_time'])); ?><br>
                                    <small class="text-muted"><?php echo date('H:i', strtotime($tripData['arrival_time'])); ?></small>
                                </td>
                                <td>
                                    <strong>$<?php echo number_format($tripData['price'], 2); ?></strong>
                                </td>
                                <td>
                                    <?php echo $tripData['available_seats']; ?> / <?php echo $tripData['total_seats']; ?>
                                    <div class="progress mt-1" style="height: 4px;">
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: <?php echo ($tripData['total_seats'] - $tripData['available_seats']) / $tripData['total_seats'] * 100; ?>%">
                                        </div>
                                    </div>
                                </td>
                                <td><?php echo htmlspecialchars($tripData['bus_number'] ?? 'N/A'); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <button class="btn btn-sm btn-outline-primary edit-trip" 
                                                data-trip='<?php echo json_encode($tripData); ?>'>
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <?php if ($isUpcoming && $tripData['available_seats'] == $tripData['total_seats']): ?>
                                            <button class="btn btn-sm btn-outline-danger delete-trip" 
                                                    data-trip-id="<?php echo $tripData['id']; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Trip Modal -->
<div class="modal fade" id="addTripModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo __('add_new_trip'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addTripForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="origin" class="form-label"><?php echo __('origin'); ?></label>
                            <input type="text" class="form-control" id="origin" name="origin" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="destination" class="form-label"><?php echo __('destination'); ?></label>
                            <input type="text" class="form-control" id="destination" name="destination" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="departure_time" class="form-label"><?php echo __('departure_time'); ?></label>
                            <input type="datetime-local" class="form-control" id="departure_time" name="departure_time" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="arrival_time" class="form-label"><?php echo __('arrival_time'); ?></label>
                            <input type="datetime-local" class="form-control" id="arrival_time" name="arrival_time" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label"><?php echo __('price_dollar'); ?></label>
                            <input type="number" class="form-control" id="price" name="price" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="total_seats" class="form-label"><?php echo __('total_seats'); ?></label>
                            <input type="number" class="form-control" id="total_seats" name="total_seats" min="1" max="100" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="bus_number" class="form-label"><?php echo __('bus_number'); ?></label>
                            <input type="text" class="form-control" id="bus_number" name="bus_number" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label"><?php echo __('description_optional'); ?></label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i><?php echo __('add_trip'); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Trip Modal -->
<div class="modal fade" id="editTripModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo __('edit_trip'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editTripForm">
                <input type="hidden" id="editTripId">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editOrigin" class="form-label"><?php echo __('origin'); ?></label>
                            <input type="text" class="form-control" id="editOrigin" name="origin" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editDestination" class="form-label"><?php echo __('destination'); ?></label>
                            <input type="text" class="form-control" id="editDestination" name="destination" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editDepartureTime" class="form-label"><?php echo __('departure_time'); ?></label>
                            <input type="datetime-local" class="form-control" id="editDepartureTime" name="departure_time" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editArrivalTime" class="form-label"><?php echo __('arrival_time'); ?></label>
                            <input type="datetime-local" class="form-control" id="editArrivalTime" name="arrival_time" required>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="editPrice" class="form-label"><?php echo __('price_dollar'); ?></label>
                            <input type="number" class="form-control" id="editPrice" name="price" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="editTotalSeats" class="form-label"><?php echo __('total_seats'); ?></label>
                            <input type="number" class="form-control" id="editTotalSeats" name="total_seats" min="1" max="100" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="editBusNumber" class="form-label"><?php echo __('bus_number'); ?></label>
                            <input type="text" class="form-control" id="editBusNumber" name="bus_number" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editDescription" class="form-label"><?php echo __('description_optional'); ?></label>
                        <textarea class="form-control" id="editDescription" name="description" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i><?php echo __('update_trip'); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Set minimum datetime to current time
document.addEventListener('DOMContentLoaded', function() {
    const now = new Date();
    const minDateTime = now.toISOString().slice(0, 16);
    document.getElementById('departure_time').min = minDateTime;
    document.getElementById('arrival_time').min = minDateTime;
    document.getElementById('editDepartureTime').min = minDateTime;
    document.getElementById('editArrivalTime').min = minDateTime;
});

// Add trip form submission
document.getElementById('addTripForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('company_id', <?php echo $currentUser['company_id']; ?>);
    
    try {
        const response = await fetch('<?php echo route('api.company.trips'); ?>', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('Trip added successfully!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('addTripModal')).hide();
            location.reload();
        } else {
            showAlert(result.errors ? result.errors.join(', ') : 'Failed to add trip', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred. Please try again.', 'danger');
    }
});

// Edit trip buttons
document.querySelectorAll('.edit-trip').forEach(button => {
    button.addEventListener('click', function() {
        const trip = JSON.parse(this.dataset.trip);
        
        document.getElementById('editTripId').value = trip.id;
        document.getElementById('editOrigin').value = trip.origin;
        document.getElementById('editDestination').value = trip.destination;
        document.getElementById('editDepartureTime').value = trip.departure_time.replace(' ', 'T');
        document.getElementById('editArrivalTime').value = trip.arrival_time.replace(' ', 'T');
        document.getElementById('editPrice').value = trip.price;
        document.getElementById('editTotalSeats').value = trip.total_seats;
        document.getElementById('editBusNumber').value = trip.bus_number;
        document.getElementById('editDescription').value = trip.description || '';
        
        const modal = new bootstrap.Modal(document.getElementById('editTripModal'));
        modal.show();
    });
});

// Edit trip form submission
document.getElementById('editTripForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const tripId = document.getElementById('editTripId').value;
    formData.append('company_id', <?php echo $currentUser['company_id']; ?>);
    
    try {
        const response = await fetch(`/api/company-trips?id=${tripId}`, {
            method: 'PUT',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('Trip updated successfully!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('editTripModal')).hide();
            location.reload();
        } else {
            showAlert(result.errors ? result.errors.join(', ') : 'Failed to update trip', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred. Please try again.', 'danger');
    }
});

// Delete trip buttons
document.querySelectorAll('.delete-trip').forEach(button => {
    button.addEventListener('click', function() {
        if (confirm('<?php echo __('confirm_delete_trip'); ?>')) {
            const tripId = this.dataset.tripId;
            
            fetch(`/api/company-trips?id=${tripId}`, {
                method: 'DELETE'
            })
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    showAlert('Trip deleted successfully!', 'success');
                    location.reload();
                } else {
                    showAlert(result.errors ? result.errors.join(', ') : 'Failed to delete trip', 'danger');
                }
            })
            .catch(error => {
                showAlert('An error occurred. Please try again.', 'danger');
            });
        }
    });
});

function showAlert(message, type) {
    const alertDiv = document.getElementById('adminAlert');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.classList.remove('d-none');
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        alertDiv.classList.add('d-none');
    }, 5000);
}
</script>

<?php require_once __DIR__ . '/footer.php'; ?>