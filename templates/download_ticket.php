<?php
$pageTitle = "Download Ticket";

// Make auth available in template scope
global $auth;

// Validate booking reference and redirect if invalid BEFORE including header
$bookingReference = $_GET['ref'] ?? '';

if (!$bookingReference) {
    header('Location: /my-tickets');
    exit;
}

$currentUser = $auth->getCurrentUser();
$ticket = new Ticket();
$ticketData = $ticket->getTicketByReference($bookingReference, $currentUser['id']);

if (!$ticketData) {
    header('Location: /my-tickets');
    exit;
}

require_once __DIR__ . '/header.php';

// Generate PDF (for now, we'll create HTML that can be printed as PDF)
$pdfResult = $ticket->generatePDF($ticketData['id'], $currentUser['id']);
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="ticket-download-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="fas fa-download me-2"></i>Download Ticket</h2>
                <div>
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print me-2"></i>Print Ticket
                    </button>
                    <a href="<?php echo route('my.tickets'); ?>" class="btn btn-outline-secondary ms-2">
                        <i class="fas fa-arrow-left me-2"></i>Back to My Tickets
                    </a>
                </div>
            </div>
            
            <!-- Ticket Design -->
            <div class="ticket-print-area bg-white p-4 border rounded shadow-sm">
                <div class="ticket-header text-center mb-4 pb-3 border-bottom">
                    <h1 class="h3 text-primary"><i class="fas fa-bus me-2"></i>Bus Tickets</h1>
                    <h2 class="h4">Bus Ticket</h2>
                </div>
                
                <div class="ticket-content">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Passenger Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td><?php echo htmlspecialchars($ticketData['first_name'] . ' ' . $ticketData['last_name']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><?php echo htmlspecialchars($ticketData['user_email']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Phone:</strong></td>
                                    <td><?php echo htmlspecialchars($ticketData['user_phone'] ?: 'N/A'); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Booking Details</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Reference:</strong></td>
                                    <td><code class="bg-light p-1"><?php echo $ticketData['booking_reference']; ?></code></td>
                                </tr>
                                <tr>
                                    <td><strong>Seat Number:</strong></td>
                                    <td><span class="badge bg-primary"><?php echo $ticketData['seat_number']; ?></span></td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td><span class="badge bg-success"><?php echo ucfirst($ticketData['status']); ?></span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Journey Details</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>From:</strong></td>
                                    <td><?php echo htmlspecialchars($ticketData['origin']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>To:</strong></td>
                                    <td><?php echo htmlspecialchars($ticketData['destination']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Date:</strong></td>
                                    <td><?php echo date('l, F j, Y', strtotime($ticketData['departure_time'])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Departure:</strong></td>
                                    <td><?php echo date('H:i', strtotime($ticketData['departure_time'])); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Arrival:</strong></td>
                                    <td><?php echo date('H:i', strtotime($ticketData['arrival_time'])); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Company Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Company:</strong></td>
                                    <td><?php echo htmlspecialchars($ticketData['company_name']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Bus Number:</strong></td>
                                    <td><?php echo htmlspecialchars($ticketData['bus_number'] ?? ''); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Contact:</strong></td>
                                    <td><?php echo htmlspecialchars($ticketData['company_email'] ?? ''); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Phone:</strong></td>
                                    <td><?php echo htmlspecialchars($ticketData['company_phone'] ?? ''); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Payment Details</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Original Price:</strong></td>
                                    <td>$<?php echo number_format($ticketData['original_price'], 2); ?></td>
                                </tr>
                                <?php if ($ticketData['discount_amount'] > 0): ?>
                                    <tr>
                                        <td><strong>Discount:</strong></td>
                                        <td class="text-success">-$<?php echo number_format($ticketData['discount_amount'], 2); ?></td>
                                    </tr>
                                    <?php if ($ticketData['coupon_code']): ?>
                                        <tr>
                                            <td><strong>Coupon:</strong></td>
                                            <td><span class="badge bg-info"><?php echo htmlspecialchars($ticketData['coupon_code'] ?? ''); ?></span></td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endif; ?>
                                <tr class="border-top">
                                    <td><strong>Final Price:</strong></td>
                                    <td><strong class="text-primary">$<?php echo number_format($ticketData['final_price'], 2); ?></strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Payment Method:</strong></td>
                                    <td>Virtual Credit</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3">Important Information</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Please arrive 30 minutes before departure</li>
                                <li><i class="fas fa-check text-success me-2"></i>Carry a valid ID for verification</li>
                                <li><i class="fas fa-check text-success me-2"></i>This ticket is non-transferable</li>
                                <li><i class="fas fa-check text-success me-2"></i>Free cancellation 1+ hours before departure</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="ticket-footer text-center pt-3 border-top">
                        <p class="mb-1"><strong>Booking Date:</strong> <?php echo date('F j, Y H:i', strtotime($ticketData['purchased_at'])); ?></p>
                        <p class="text-muted small mb-0">Thank you for choosing Bus Tickets. Have a safe journey!</p>
                    </div>
                </div>
            </div>
            
            <div class="mt-4 text-center no-print">
                <p class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    Save this page as PDF using your browser's print function or screenshot for mobile access.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .navbar, .no-print, footer {
        display: none !important;
    }
    
    .container {
        max-width: none !important;
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .ticket-print-area {
        border: 2px solid #000 !important;
        box-shadow: none !important;
        margin: 0 !important;
    }
    
    body {
        font-size: 12px;
    }
    
    .h3, .h4, .h5 {
        font-size: 16px !important;
        margin-bottom: 10px !important;
    }
    
    .table td {
        padding: 5px !important;
    }
}

.ticket-print-area {
    background: white;
    max-width: 800px;
    margin: 0 auto;
}
</style>

<?php require_once __DIR__ . '/footer.php'; ?>