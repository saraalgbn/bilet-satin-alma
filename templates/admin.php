<?php
$pageTitle = __('admin_panel');
require_once __DIR__ . '/header.php';

$company = new Company();
$coupon = new Coupon();
$trip = new Trip();

$companies = $company->getAllCompanies();
$coupons = $coupon->getAllCoupons();

// Get some basic statistics
$db = Database::getInstance()->getConnection();
$stats = [];

$stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
$stats['users'] = $stmt->fetch()['count'];

$stmt = $db->query("SELECT COUNT(*) as count FROM companies");
$stats['companies'] = $stmt->fetch()['count'];

$stmt = $db->query("SELECT COUNT(*) as count FROM trips WHERE departure_time > datetime('now')");
$stats['upcoming_trips'] = $stmt->fetch()['count'];

$stmt = $db->query("SELECT COUNT(*) as count FROM tickets WHERE status = 'active'");
$stats['active_tickets'] = $stmt->fetch()['count'];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-cog me-2"></i><?php echo __('admin_panel'); ?></h2>
    <div class="admin-actions">
        <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addCompanyModal">
            <i class="fas fa-plus me-2"></i><?php echo __('add_company'); ?>
        </button>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCouponModal">
            <i class="fas fa-tag me-2"></i><?php echo __('add_coupon'); ?>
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
                        <h4><?php echo $stats['users']; ?></h4>
                        <p class="mb-0"><?php echo __('registered_users'); ?></p>
                    </div>
                    <div>
                        <i class="fas fa-users fa-2x"></i>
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
                        <h4><?php echo $stats['companies']; ?></h4>
                        <p class="mb-0"><?php echo __('bus_companies'); ?></p>
                    </div>
                    <div>
                        <i class="fas fa-building fa-2x"></i>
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
                        <h4><?php echo $stats['upcoming_trips']; ?></h4>
                        <p class="mb-0"><?php echo __('upcoming_trips_count'); ?></p>
                    </div>
                    <div>
                        <i class="fas fa-route fa-2x"></i>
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
                        <h4><?php echo $stats['active_tickets']; ?></h4>
                        <p class="mb-0"><?php echo __('active_tickets'); ?></p>
                    </div>
                    <div>
                        <i class="fas fa-ticket-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Companies Management -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-building me-2"></i><?php echo __('manage_companies'); ?></h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><?php echo __('name'); ?></th>
                        <th><?php echo __('email'); ?></th>
                        <th><?php echo __('phone'); ?></th>
                        <th><?php echo __('admins'); ?></th>
                        <th><?php echo __('trips'); ?></th>
                        <th><?php echo __('actions'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($companies as $companyData): ?>
                        <?php
                        // Get company admin count
                        $stmt = $db->prepare("SELECT COUNT(*) as count FROM users WHERE company_id = ? AND role = 'company_admin'");
                        $stmt->execute([$companyData['id']]);
                        $adminCount = $stmt->fetch()['count'];
                        
                        // Get trip count
                        $stmt = $db->prepare("SELECT COUNT(*) as count FROM trips WHERE company_id = ?");
                        $stmt->execute([$companyData['id']]);
                        $tripCount = $stmt->fetch()['count'];
                        ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($companyData['name'] ?? ''); ?></strong>
                            </td>
                            <td><?php echo htmlspecialchars($companyData['email'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($companyData['phone'] ?? 'N/A'); ?></td>
                            <td>
                                <span class="badge bg-info"><?php echo $adminCount; ?></span>
                                <button class="btn btn-sm btn-outline-primary ms-1 manage-admins" 
                                        data-company-id="<?php echo $companyData['id']; ?>"
                                        data-company-name="<?php echo htmlspecialchars($companyData['name'] ?? ''); ?>">
                                    <i class="fas fa-user-cog"></i>
                                </button>
                            </td>
                            <td><span class="badge bg-secondary"><?php echo $tripCount; ?></span></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-primary edit-company" 
                                            data-company='<?php echo json_encode($companyData); ?>'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <?php if ($adminCount == 0 && $tripCount == 0): ?>
                                        <button class="btn btn-sm btn-outline-danger delete-company" 
                                                data-company-id="<?php echo $companyData['id']; ?>">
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
    </div>
</div>

<!-- Coupons Management -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-tag me-2"></i><?php echo __('manage_coupons'); ?></h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th><?php echo __('code'); ?></th>
                        <th><?php echo __('description'); ?></th>
                        <th><?php echo __('discount_type'); ?></th>
                        <th><?php echo __('discount_value'); ?></th>
                        <th><?php echo __('valid_from'); ?> / <?php echo __('valid_until'); ?></th>
                        <th><?php echo __('usage_count'); ?></th>
                        <th><?php echo __('status'); ?></th>
                        <th><?php echo __('actions'); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($coupons as $couponData): ?>
                        <?php
                        $isActive = $couponData['is_active'] && 
                                   strtotime($couponData['valid_from']) <= time() && 
                                   strtotime($couponData['valid_until']) >= time();
                        $statusClass = $isActive ? 'success' : 'secondary';
                        $statusText = $isActive ? __('active') : __('inactive');
                        ?>
                        <tr>
                            <td>
                                <code class="bg-light p-1"><?php echo htmlspecialchars($couponData['code'] ?? ''); ?></code>
                            </td>
                            <td><?php echo htmlspecialchars($couponData['description'] ?? 'N/A'); ?></td>
                            <td>
                                <span class="badge bg-info">
                                    <?php echo ucfirst($couponData['discount_type'] ?? 'fixed'); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($couponData['discount_type'] === 'percentage'): ?>
                                    <?php echo $couponData['discount_value']; ?>%
                                <?php else: ?>
                                    $<?php echo number_format($couponData['discount_value'], 2); ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small>
                                    <?php echo date('M j, Y', strtotime($couponData['valid_from'])); ?><br>
                                    to <?php echo date('M j, Y', strtotime($couponData['valid_until'])); ?>
                                </small>
                            </td>
                            <td>
                                <?php echo $couponData['usage_count'] ?? 0; ?>
                                <?php if (($couponData['usage_limit'] ?? 0) > 0): ?>
                                    / <?php echo $couponData['usage_limit']; ?>
                                <?php else: ?>
                                    / <?php echo __('unlimited'); ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-outline-primary edit-coupon" 
                                            data-coupon='<?php echo json_encode($couponData); ?>'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-coupon" 
                                            data-coupon-id="<?php echo $couponData['id']; ?>">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Company Modal -->
<div class="modal fade" id="addCompanyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo __('add_new_company'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addCompanyForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="companyName" class="form-label"><?php echo __('company_name'); ?></label>
                        <input type="text" class="form-control" id="companyName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="companyEmail" class="form-label"><?php echo __('email'); ?></label>
                        <input type="email" class="form-control" id="companyEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="companyPhone" class="form-label"><?php echo __('phone'); ?></label>
                        <input type="tel" class="form-control" id="companyPhone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="companyAddress" class="form-label"><?php echo __('address'); ?></label>
                        <textarea class="form-control" id="companyAddress" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo __('cancel'); ?></button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i><?php echo __('add_company'); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Add Coupon Modal -->
<div class="modal fade" id="addCouponModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo __('add_new_coupon'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addCouponForm">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="couponCode" class="form-label"><?php echo __('code'); ?></label>
                            <input type="text" class="form-control" id="couponCode" name="code" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="discountType" class="form-label"><?php echo __('discount_type'); ?></label>
                            <select class="form-control" id="discountType" name="discount_type" required>
                                <option value="percentage"><?php echo __('percentage'); ?></option>
                                <option value="fixed"><?php echo __('fixed'); ?></option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label"><?php echo __('description'); ?></label>
                        <input type="text" class="form-control" id="description" name="description">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="discountValue" class="form-label"><?php echo __('discount_value'); ?></label>
                            <input type="number" class="form-control" id="discountValue" name="discount_value" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="minPurchase" class="form-label"><?php echo __('min_purchase'); ?></label>
                            <input type="number" class="form-control" id="minPurchase" name="min_purchase" step="0.01" min="0" value="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="usageLimit" class="form-label"><?php echo __('usage_limit'); ?></label>
                            <input type="number" class="form-control" id="usageLimit" name="usage_limit" min="0" value="0" placeholder="0 = <?php echo __('unlimited'); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="validFrom" class="form-label"><?php echo __('valid_from'); ?></label>
                            <input type="datetime-local" class="form-control" id="validFrom" name="valid_from" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="validUntil" class="form-label"><?php echo __('valid_until'); ?></label>
                            <input type="datetime-local" class="form-control" id="validUntil" name="valid_until" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo __('cancel'); ?></button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-tag me-2"></i><?php echo __('add_coupon'); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Company Modal -->
<div class="modal fade" id="editCompanyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo __('edit_company'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCompanyForm">
                <input type="hidden" id="editCompanyId" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editCompanyName" class="form-label"><?php echo __('company_name'); ?></label>
                        <input type="text" class="form-control" id="editCompanyName" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="editCompanyEmail" class="form-label"><?php echo __('email'); ?></label>
                        <input type="email" class="form-control" id="editCompanyEmail" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="editCompanyPhone" class="form-label"><?php echo __('phone'); ?></label>
                        <input type="tel" class="form-control" id="editCompanyPhone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label for="editCompanyAddress" class="form-label"><?php echo __('address'); ?></label>
                        <textarea class="form-control" id="editCompanyAddress" name="address" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo __('cancel'); ?></button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i><?php echo __('save_changes'); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Coupon Modal -->
<div class="modal fade" id="editCouponModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo __('edit_coupon'); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editCouponForm">
                <input type="hidden" id="editCouponId" name="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editCouponCode" class="form-label"><?php echo __('code'); ?></label>
                            <input type="text" class="form-control" id="editCouponCode" name="code" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editDiscountType" class="form-label"><?php echo __('discount_type'); ?></label>
                            <select class="form-control" id="editDiscountType" name="discount_type" required>
                                <option value="percentage"><?php echo __('percentage'); ?></option>
                                <option value="fixed"><?php echo __('fixed'); ?></option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editDescription" class="form-label"><?php echo __('description'); ?></label>
                        <input type="text" class="form-control" id="editDescription" name="description">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="editDiscountValue" class="form-label"><?php echo __('discount_value'); ?></label>
                            <input type="number" class="form-control" id="editDiscountValue" name="discount_value" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="editMinPurchase" class="form-label"><?php echo __('min_purchase'); ?></label>
                            <input type="number" class="form-control" id="editMinPurchase" name="min_purchase" step="0.01" min="0" value="0">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="editUsageLimit" class="form-label"><?php echo __('usage_limit'); ?></label>
                            <input type="number" class="form-control" id="editUsageLimit" name="usage_limit" min="0" value="0" placeholder="0 = <?php echo __('unlimited'); ?>">
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="editValidFrom" class="form-label"><?php echo __('valid_from'); ?></label>
                            <input type="datetime-local" class="form-control" id="editValidFrom" name="valid_from" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="editValidUntil" class="form-label"><?php echo __('valid_until'); ?></label>
                            <input type="datetime-local" class="form-control" id="editValidUntil" name="valid_until" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="editIsActive" name="is_active" value="1">
                            <label class="form-check-label" for="editIsActive">
                                <?php echo __('is_active'); ?>
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo __('cancel'); ?></button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i><?php echo __('save_changes'); ?>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Manage Admins Modal -->
<div class="modal fade" id="manageAdminsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-cog me-2"></i><?php echo __('manage_company_admins'); ?>: <span id="adminCompanyName"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="adminCompanyId">
                
                <!-- Add New Admin Form -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-user-plus me-2"></i><?php echo __('add_new_admin'); ?></h6>
                    </div>
                    <div class="card-body">
                        <form id="addAdminForm">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="adminUsername" class="form-label"><?php echo __('username'); ?></label>
                                    <input type="text" class="form-control" id="adminUsername" name="username" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="adminEmail" class="form-label"><?php echo __('email'); ?></label>
                                    <input type="email" class="form-control" id="adminEmail" name="email" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="adminFirstName" class="form-label"><?php echo __('first_name'); ?></label>
                                    <input type="text" class="form-control" id="adminFirstName" name="first_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="adminLastName" class="form-label"><?php echo __('last_name'); ?></label>
                                    <input type="text" class="form-control" id="adminLastName" name="last_name" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="adminPassword" class="form-label"><?php echo __('password'); ?></label>
                                    <input type="password" class="form-control" id="adminPassword" name="password" required minlength="6">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="adminPhone" class="form-label"><?php echo __('phone'); ?></label>
                                    <input type="tel" class="form-control" id="adminPhone" name="phone">
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i><?php echo __('add_company'); ?>
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Existing Admins List -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-users me-2"></i><?php echo __('current_admins'); ?></h6>
                    </div>
                    <div class="card-body">
                        <div id="adminsList">
                            <div class="text-center">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden"><?php echo __('loading'); ?>...</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo __('cancel'); ?></button>
            </div>
        </div>
    </div>
</div>

<script>
// Admin functionality will be implemented here
document.getElementById('addCompanyForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('<?php echo route('api.admin'); ?>?action=add_company', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('<?php echo __('company_added_successfully'); ?>!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('addCompanyModal')).hide();
            location.reload();
        } else {
            showAlert(result.errors ? result.errors.join(', ') : '<?php echo __('failed_to_add_company'); ?>', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred. Please try again.', 'danger');
    }
});

document.getElementById('addCouponForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    
    try {
        const response = await fetch('<?php echo route('api.admin'); ?>?action=add_coupon', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('<?php echo __('coupon_added_successfully'); ?>!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('addCouponModal')).hide();
            location.reload();
        } else {
            showAlert(result.errors ? result.errors.join(', ') : '<?php echo __('failed_to_add_coupon'); ?>', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred. Please try again.', 'danger');
    }
});

function showAlert(message, type) {
    const alertDiv = document.getElementById('adminAlert');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    alertDiv.classList.remove('d-none');
    
    setTimeout(() => {
        alertDiv.classList.add('d-none');
    }, 5000);
}

// Delete Company Button
document.querySelectorAll('.delete-company').forEach(button => {
    button.addEventListener('click', async function() {
        const companyId = this.getAttribute('data-company-id');
        
        if (!confirm('<?php echo __('confirm_delete'); ?>')) {
            return;
        }
        
        try {
            const response = await fetch(`<?php echo route('api.admin'); ?>?action=delete_company&id=${companyId}`, {
                method: 'DELETE'
            });
            
            const result = await response.json();
            
            if (result.success) {
                showAlert('<?php echo __('company_deleted_successfully'); ?>!', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert(result.error || '<?php echo __('failed_to_delete_company'); ?>', 'danger');
            }
        } catch (error) {
            showAlert('An error occurred. Please try again.', 'danger');
        }
    });
});

// Edit Company Button
document.querySelectorAll('.edit-company').forEach(button => {
    button.addEventListener('click', function() {
        const companyData = JSON.parse(this.getAttribute('data-company'));
        
        // Pre-fill the form
        document.getElementById('editCompanyId').value = companyData.id;
        document.getElementById('editCompanyName').value = companyData.name || '';
        document.getElementById('editCompanyEmail').value = companyData.email || '';
        document.getElementById('editCompanyPhone').value = companyData.phone || '';
        document.getElementById('editCompanyAddress').value = companyData.address || '';
        
        // Show modal
        new bootstrap.Modal(document.getElementById('editCompanyModal')).show();
    });
});

// Edit Company Form Submit
document.getElementById('editCompanyForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const companyId = document.getElementById('editCompanyId').value;
    
    // Convert FormData to URL-encoded string for PUT request
    const params = new URLSearchParams(formData).toString();
    
    try {
        const response = await fetch(`<?php echo route('api.admin'); ?>?action=update_company&id=${companyId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: params
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('<?php echo __('company_updated_successfully'); ?>!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('editCompanyModal')).hide();
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert(result.errors ? result.errors.join(', ') : '<?php echo __('failed_to_update_company'); ?>', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred. Please try again.', 'danger');
    }
});

// Manage Admins Button
document.querySelectorAll('.manage-admins').forEach(button => {
    button.addEventListener('click', async function() {
        const companyId = this.getAttribute('data-company-id');
        const companyName = this.getAttribute('data-company-name');
        
        // Set company info
        document.getElementById('adminCompanyId').value = companyId;
        document.getElementById('adminCompanyName').textContent = companyName;
        
        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('manageAdminsModal'));
        modal.show();
        
        // Load existing admins
        await loadCompanyAdmins(companyId);
    });
});

// Load Company Admins
async function loadCompanyAdmins(companyId) {
    const adminsList = document.getElementById('adminsList');
    adminsList.innerHTML = '<div class="text-center"><div class="spinner-border text-primary" role="status"></div></div>';
    
    try {
        const response = await fetch(`<?php echo route('api.admin'); ?>?action=get_company_admins&company_id=${companyId}`);
        const result = await response.json();
        
        if (result.success && result.admins && result.admins.length > 0) {
            let html = '<div class="list-group">';
            result.admins.forEach(admin => {
                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-1">${admin.first_name} ${admin.last_name}</h6>
                            <p class="mb-1"><small class="text-muted"><i class="fas fa-envelope me-1"></i>${admin.email}</small></p>
                            <p class="mb-0"><small class="text-muted"><i class="fas fa-user me-1"></i>${admin.username}</small></p>
                        </div>
                        <button class="btn btn-sm btn-outline-danger remove-admin" data-admin-id="${admin.id}">
                            <i class="fas fa-trash"></i> Remove
                        </button>
                    </div>
                `;
            });
            html += '</div>';
            adminsList.innerHTML = html;
            
            // Add event listeners to remove buttons
            document.querySelectorAll('.remove-admin').forEach(btn => {
                btn.addEventListener('click', async function() {
                    const adminId = this.getAttribute('data-admin-id');
                    if (confirm('Are you sure you want to remove this admin?')) {
                        await removeCompanyAdmin(adminId, companyId);
                    }
                });
            });
        } else {
            adminsList.innerHTML = '<p class="text-muted text-center"><?php echo __('no_admins_found'); ?></p>';
        }
    } catch (error) {
        adminsList.innerHTML = '<p class="text-danger text-center">Failed to load admins.</p>';
    }
}

// Add Admin Form Submit
document.getElementById('addAdminForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const companyId = document.getElementById('adminCompanyId').value;
    formData.append('company_id', companyId);
    
    try {
        const response = await fetch('<?php echo route('api.admin'); ?>?action=add_company_admin', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('<?php echo __('admin_added_successfully'); ?>!', 'success');
            this.reset();
            await loadCompanyAdmins(companyId);
        } else {
            showAlert(result.errors ? result.errors.join(', ') : '<?php echo __('failed_to_add_admin'); ?>', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred. Please try again.', 'danger');
    }
});

// Remove Company Admin
async function removeCompanyAdmin(adminId, companyId) {
    try {
        const response = await fetch(`<?php echo route('api.admin'); ?>?action=remove_company_admin&id=${adminId}`, {
            method: 'DELETE'
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('<?php echo __('admin_removed_successfully'); ?>!', 'success');
            await loadCompanyAdmins(companyId);
        } else {
            showAlert(result.error || '<?php echo __('failed_to_remove_admin'); ?>', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred. Please try again.', 'danger');
    }
}

// Delete Coupon Button
document.querySelectorAll('.delete-coupon').forEach(button => {
    button.addEventListener('click', async function() {
        const couponId = this.getAttribute('data-coupon-id');
        
        if (!confirm('<?php echo __('confirm_delete'); ?>')) {
            return;
        }
        
        try {
            const response = await fetch(`<?php echo route('api.admin'); ?>?action=delete_coupon&id=${couponId}`, {
                method: 'DELETE'
            });
            
            const result = await response.json();
            
            if (result.success) {
                showAlert('<?php echo __('coupon_deleted_successfully'); ?>!', 'success');
                setTimeout(() => location.reload(), 1000);
            } else {
                showAlert(result.error || '<?php echo __('failed_to_delete_coupon'); ?>', 'danger');
            }
        } catch (error) {
            showAlert('An error occurred. Please try again.', 'danger');
        }
    });
});

// Edit Coupon Button
document.querySelectorAll('.edit-coupon').forEach(button => {
    button.addEventListener('click', function() {
        const couponData = JSON.parse(this.getAttribute('data-coupon'));
        
        // Pre-fill the form
        document.getElementById('editCouponId').value = couponData.id;
        document.getElementById('editCouponCode').value = couponData.code || '';
        document.getElementById('editDescription').value = couponData.description || '';
        document.getElementById('editDiscountType').value = couponData.discount_type || 'percentage';
        document.getElementById('editDiscountValue').value = couponData.discount_value || 0;
        document.getElementById('editMinPurchase').value = couponData.min_purchase || 0;
        document.getElementById('editUsageLimit').value = couponData.usage_limit || 0;
        
        // Convert datetime strings to datetime-local format
        if (couponData.valid_from) {
            const validFrom = new Date(couponData.valid_from);
            document.getElementById('editValidFrom').value = validFrom.toISOString().slice(0, 16);
        }
        if (couponData.valid_until) {
            const validUntil = new Date(couponData.valid_until);
            document.getElementById('editValidUntil').value = validUntil.toISOString().slice(0, 16);
        }
        
        document.getElementById('editIsActive').checked = couponData.is_active == 1;
        
        // Show modal
        new bootstrap.Modal(document.getElementById('editCouponModal')).show();
    });
});

// Edit Coupon Form Submit
document.getElementById('editCouponForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const couponId = document.getElementById('editCouponId').value;
    
    // Add is_active value
    if (document.getElementById('editIsActive').checked) {
        formData.set('is_active', '1');
    } else {
        formData.set('is_active', '0');
    }
    
    // Convert FormData to URL-encoded string for PUT request
    const params = new URLSearchParams(formData).toString();
    
    try {
        const response = await fetch(`<?php echo route('api.admin'); ?>?action=update_coupon&id=${couponId}`, {
            method: 'PUT',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: params
        });
        
        const result = await response.json();
        
        if (result.success) {
            showAlert('<?php echo __('coupon_updated_successfully'); ?>!', 'success');
            bootstrap.Modal.getInstance(document.getElementById('editCouponModal')).hide();
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert(result.errors ? result.errors.join(', ') : '<?php echo __('failed_to_update_coupon'); ?>', 'danger');
        }
    } catch (error) {
        showAlert('An error occurred. Please try again.', 'danger');
    }
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>