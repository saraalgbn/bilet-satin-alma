<?php
$pageTitle = "My Tickets";
require_once __DIR__ . '/header.php';

$currentUser = $auth->getCurrentUser();
$ticket = new Ticket();
$userTickets = $ticket->getUserTickets($currentUser['id']);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="fas fa-ticket-alt me-2"></i><?php echo __('my_tickets'); ?></h2>
    <div class="user-info">
        <span class="badge bg-success fs-6">
            <i class="fas fa-wallet me-1"></i><?php echo __('credit'); ?>: $<?php echo number_format($currentUser['virtual_credit'], 2); ?>
        </span>
    </div>
</div>

<?php if (empty($userTickets)): ?>
    <div class="text-center py-5">
        <i class="fas fa-ticket-alt fa-3x text-muted mb-3"></i>
        <h4><?php echo __('no_tickets_found'); ?></h4>
        <p class="text-muted"><?php echo __('no_tickets_message'); ?></p>
        <a href="<?php echo route('search'); ?>" class="btn btn-primary">
            <i class="fas fa-search me-2"></i><?php echo __('search_trips'); ?>
        </a>
    </div>
<?php else: ?>
    <div class="tickets-list">
        <?php foreach ($userTickets as $ticketData): ?>
            <?php
            $departureTime = strtotime($ticketData['departure_time']);
            $canCancel = ($departureTime > time() + 3600) && $ticketData['status'] === 'active'; // 1 hour buffer
            $statusClass = match($ticketData['status']) {
                'active' => 'success',
                'cancelled' => 'danger',
                'used' => 'secondary',
                default => 'secondary'
            };
            ?>
            
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="ticket-header d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title mb-0">
                                    <?php echo htmlspecialchars($ticketData['origin']); ?> 
                                    <i class="fas fa-arrow-right text-primary mx-2"></i>
                                    <?php echo htmlspecialchars($ticketData['destination']); ?>
                                </h5>
                                <span class="badge bg-<?php echo $statusClass; ?>">
                                    <?php echo ucfirst($ticketData['status']); ?>
                                </span>
                            </div>
                            
                            <div class="ticket-details">
                                <div class="row">
                                    <div class="col-sm-6">
                                        <p class="mb-1">
                                            <strong><i class="fas fa-building me-1"></i><?php echo __('company_label'); ?></strong> 
                                            <?php echo htmlspecialchars($ticketData['company_name']); ?>
                                        </p>
                                        <p class="mb-1">
                                            <strong><i class="fas fa-bus me-1"></i><?php echo __('bus_label'); ?></strong> 
                                            <?php echo htmlspecialchars($ticketData['bus_number']); ?>
                                        </p>
                                        <p class="mb-1">
                                            <strong><i class="fas fa-chair me-1"></i><?php echo __('seat_label'); ?></strong> 
                                            <?php echo $ticketData['seat_number']; ?>
                                        </p>
                                    </div>
                                    <div class="col-sm-6">
                                        <p class="mb-1">
                                            <strong><i class="fas fa-calendar me-1"></i><?php echo __('date_label'); ?></strong> 
                                            <?php echo date('M j, Y', $departureTime); ?>
                                        </p>
                                        <p class="mb-1">
                                            <strong><i class="fas fa-clock me-1"></i><?php echo __('time_label'); ?></strong> 
                                            <?php echo date('H:i', $departureTime); ?> - 
                                            <?php echo date('H:i', strtotime($ticketData['arrival_time'])); ?>
                                        </p>
                                        <p class="mb-1">
                                            <strong><i class="fas fa-hashtag me-1"></i><?php echo __('reference'); ?>:</strong> 
                                            <code><?php echo $ticketData['booking_reference']; ?></code>
                                        </p>
                                    </div>
                                </div>
                                
                                <?php if ($ticketData['coupon_code']): ?>
                                    <p class="mb-1">
                                        <strong><i class="fas fa-tag me-1"></i><?php echo __('coupon_label'); ?></strong> 
                                        <span class="badge bg-info"><?php echo htmlspecialchars($ticketData['coupon_code']); ?></span>
                                        <span class="text-success">
                                            (-$<?php echo number_format($ticketData['discount_amount'], 2); ?>)
                                        </span>
                                    </p>
                                <?php endif; ?>
                                
                                <p class="mb-1">
                                    <strong><i class="fas fa-calendar-plus me-1"></i><?php echo __('booked'); ?>:</strong> 
                                    <?php echo date('M j, Y H:i', strtotime($ticketData['purchased_at'])); ?>
                                </p>
                                
                                <?php if ($ticketData['cancelled_at']): ?>
                                    <p class="mb-1 text-danger">
                                        <strong><i class="fas fa-times me-1"></i><?php echo __('cancelled_label'); ?></strong> 
                                        <?php echo date('M j, Y H:i', strtotime($ticketData['cancelled_at'])); ?>
                                    </p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="ticket-actions text-md-end">
                                <div class="price-info mb-3">
                                    <?php if ($ticketData['discount_amount'] > 0): ?>
                                        <div class="text-muted">
                                            <small><?php echo __('original_label'); ?>: $<?php echo number_format($ticketData['original_price'], 2); ?></small>
                                        </div>
                                    <?php endif; ?>
                                    <h4 class="text-primary mb-0">
                                        $<?php echo number_format($ticketData['final_price'], 2); ?>
                                    </h4>
                                </div>
                                
                                <div class="action-buttons">
                                    <?php if ($ticketData['status'] === 'active'): ?>
                                        <a href="<?php echo route('download.ticket') . '?ref=' . $ticketData['booking_reference']; ?>" 
                                           class="btn btn-outline-primary btn-sm mb-2">
                                            <i class="fas fa-download me-1"></i><?php echo __('download_pdf'); ?>
                                        </a>
                                        
                                        <?php if ($canCancel): ?>
                                            <button class="btn btn-outline-danger btn-sm cancel-ticket" 
                                                    data-ticket-id="<?php echo $ticketData['id']; ?>"
                                                    data-reference="<?php echo $ticketData['booking_reference']; ?>">
                                                <i class="fas fa-times me-1"></i><?php echo __('cancel_ticket'); ?>
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-outline-secondary btn-sm" disabled title="Cannot cancel less than 1 hour before departure">
                                                <i class="fas fa-times me-1"></i><?php echo __('cannot_cancel'); ?>
                                            </button>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Cancel Confirmation Modal -->
<div class="modal fade" id="cancelModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Ticket</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to cancel ticket <strong id="cancelReference"></strong>?</p>
                <p class="text-success">The full amount will be refunded to your virtual credit.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Keep Ticket</button>
                <button type="button" class="btn btn-danger" id="confirmCancel">
                    <i class="fas fa-times me-2"></i>Cancel Ticket
                </button>
            </div>
        </div>
    </div>
</div>

<script>
let ticketToCancel = null;
const cancelTicketUrl = '<?php echo route('api.cancel.ticket'); ?>';

// Handle cancel ticket buttons
document.querySelectorAll('.cancel-ticket').forEach(button => {
    button.addEventListener('click', function() {
        ticketToCancel = this.dataset.ticketId;
        document.getElementById('cancelReference').textContent = this.dataset.reference;
        
        const modal = new bootstrap.Modal(document.getElementById('cancelModal'));
        modal.show();
    });
});

// Handle cancel confirmation
document.getElementById('confirmCancel').addEventListener('click', async function() {
    if (!ticketToCancel) return;
    
    const button = this;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i><?php echo __('cancelling'); ?>';
    button.disabled = true;
    
    try {
        const response = await fetch(cancelTicketUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                ticket_id: ticketToCancel
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            // Close modal and reload page
            bootstrap.Modal.getInstance(document.getElementById('cancelModal')).hide();
            location.reload();
        } else {
            alert('<?php echo __('cancellation_failed'); ?> ' + result.error);
            button.innerHTML = originalText;
            button.disabled = false;
        }
    } catch (error) {
        alert('<?php echo __('cancellation_failed_try_again'); ?>');
        button.innerHTML = originalText;
        button.disabled = false;
    }
});
</script>

<?php require_once __DIR__ . '/footer.php'; ?>