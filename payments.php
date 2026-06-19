<?php
session_start();
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Include header
include 'includes/header.php';
?>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <?php include 'includes/sidebar.php'; ?>
        
        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Payments Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addPaymentModal">
                        <i class="bi bi-plus-lg"></i> Add New Payment
                    </button>
                </div>
            </div>
            
            <!-- Payments Table -->
            <div class="table-responsive">
                <table class="table table-striped table-sm" id="paymentsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Transaction Number</th>
                            <th>Amount</th>
                            <th>Payment Method</th>
                            <th>Payment Date</th>
                            <th>Payment Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Payments will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Add Payment Modal -->
<div class="modal fade" id="addPaymentModal" tabindex="-1" aria-labelledby="addPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPaymentModalLabel">Add New Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addPaymentForm">
                    <div class="mb-3">
                        <label for="order_id" class="form-label">Order</label>
                        <select class="form-select" id="order_id" name="order_id" required>
                            <option value="">Select Order</option>
                            <!-- Options will be loaded via AJAX -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="transaction_number" class="form-label">Transaction Number</label>
                        <input type="text" class="form-control" id="transaction_number" name="transaction_number" required>
                    </div>
                    <div class="mb-3">
                        <label for="amount" class="form-label">Amount (₱)</label>
                        <input type="number" class="form-control" id="amount" name="amount" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method</label>
                        <select class="form-select" id="payment_method" name="payment_method" required>
                            <option value="Cash">Cash</option>
                            <option value="GCash">GCash</option>
                            <option value="Maya">Maya</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="payment_status" class="form-label">Payment Status</label>
                        <select class="form-select" id="payment_status" name="payment_status" required>
                            <option value="Paid">Paid</option>
                            <option value="Unpaid">Unpaid</option>
                            <option value="Partially Paid">Partially Paid</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Payment</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Payment Modal -->
<div class="modal fade" id="editPaymentModal" tabindex="-1" aria-labelledby="editPaymentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPaymentModalLabel">Edit Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editPaymentForm">
                    <input type="hidden" id="editPaymentId" name="id">
                    <div class="mb-3">
                        <label for="editOrderId" class="form-label">Order</label>
                        <select class="form-select" id="editOrderId" name="order_id" required>
                            <option value="">Select Order</option>
                            <!-- Options will be loaded via AJAX -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editTransactionNumber" class="form-label">Transaction Number</label>
                        <input type="text" class="form-control" id="editTransactionNumber" name="transaction_number" required>
                    </div>
                    <div.class="mb-3">
                        <label for="editAmount" class="form-label">Amount (₱)</label>
                        <input type="number" class="form-control" id="editAmount" name="amount" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="editPaymentMethod" class="form-label">Payment Method</label>
                        <select class="form-select" id="editPaymentMethod" name="payment_method" required>
                            <option value="Cash">Cash</option>
                            <option value="GCash">GCash</option>
                            <option value="Maya">Maya</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editPaymentStatus" class="form-label">Payment Status</label>
                        <select class="form-select" id="editPaymentStatus" name="payment_status" required>
                            <option value="Paid">Paid</option>
                            <option value="Unpaid">Unpaid</option>
                            <option value="Partially Paid">Partially Paid</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Payment</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script>
$(document).ready(function() {
    // Load orders for dropdown
    loadOrdersDropdown();
    // Load payments data
    loadPayments();
    
    // Add payment form submission
    $('#addPaymentForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'api/payments.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#addPaymentModal').modal('hide');
                    $('#addPaymentForm')[0].reset();
                    loadPayments();
                    showToast('Success', response.message, 'success');
                } else {
                    showToast('Error', response.message, 'error');
                }
            },
            error: function() {
                showToast('Error', 'Failed to add payment', 'error');
            }
        });
    });
    
    // Edit payment form submission
    $('#editPaymentForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'api/payments.php',
            type: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#editPaymentModal').modal('hide');
                    loadPayments();
                    showToast('Success', response.message, 'success');
                } else {
                    showToast('Error', response.message, 'error');
                }
            },
            error: function() {
                showToast('Error', 'Failed to update payment', 'error');
            }
        });
    });
    
    // Load payments function
    function loadPayments() {
        $.ajax({
            url: 'api/payments.php',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let rows = '';
                    response.data.forEach(function(payment) {
                        rows += `<tr>
                            <td>${payment.id}</td>
                            <td>${payment.order_number}</td>
                            <td>${payment.customer_first_name} ${payment.customer_last_name}</td>
                            <td>${payment.transaction_number}</td>
                            <td>₱${parseFloat(payment.amount).toFixed(2)}</td>
                            <td>${payment.payment_method}</td>
                            <td>${payment.payment_date}</td>
                            <td><span class="badge bg-${getPaymentStatusBadgeClass(payment.payment_status)}">${payment.payment_status}</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="editPayment(${payment.id})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deletePayment(${payment.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                    });
                    $('#paymentsTable tbody').html(rows);
                    // Initialize DataTable
                    if (!$.fn.dataTable.isDataTable('#paymentsTable')) {
                        $('#paymentsTable').DataTable({
                            responsive: true,
                            pageLength: 10
                        });
                    }
                }
            }
        });
    }
    
    // Load orders dropdown
    function loadOrdersDropdown() {
        $.ajax({
            url: 'api/orders.php',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let options = '<option value="">Select Order</option>';
                    response.data.forEach(function(order) {
                        options += `<option value="${order.id}">${order.order_number} - ${order.customer_first_name} ${order.customer_last_name}</option>`;
                    });
                    $('#order_id, #editOrderId').html(options);
                }
            }
        });
    }
    
    // Edit payment function
    function editPayment(id) {
        $.ajax({
            url: `api/payments.php?id=${id}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const payment = response.data;
                    $('#editPaymentId').val(payment.id);
                    $('#editOrderId').val(payment.order_id);
                    $('#editTransactionNumber').val(payment.transaction_number);
                    $('#editAmount').val(payment.amount);
                    $('#editPaymentMethod').val(payment.payment_method);
                    $('#editPaymentStatus').val(payment.payment_status);
                    $('#editPaymentModal').modal('show');
                } else {
                    showToast('Error', response.message, 'error');
                }
            }
        });
    }
    
    // Delete payment function
    function deletePayment(id) {
        if (confirm('Are you sure you want to delete this payment?')) {
            $.ajax({
                url: `api/payments.php?id=${id}`,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        loadPayments();
                        showToast('Success', response.message, 'success');
                    } else {
                        showToast('Error', response.message, 'error');
                    }
                }
            });
        }
    }
    
    // Helper function for badge classes
    function getPaymentStatusBadgeClass(status) {
        switch(status) {
            case 'Paid': return 'success';
            case 'Partially Paid': return 'warning';
            default: return 'danger';
        }
    }
    
    // Toast notification function
    function showToast(title, message, type) {
        const toastEl = document.createElement('div');
        toastEl.className = `toast align-items-center text-bg-${type} border-0 position-fixed bottom-0 end-0 m-3`;
        toastEl.setAttribute('role', 'alert');
        toastEl.setAttribute('aria-live', 'assertive');
        toastEl.setAttribute('aria-atomic', 'true');
        toastEl.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    <strong>${title}:</strong> ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;
        document.body.appendChild(toastEl);
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
        toastEl.addEventListener('hidden.bs.toast', function () {
            toastEl.remove();
        });
    }
});
</script>