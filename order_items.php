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
                <h1 class="h2">Order Items Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addOrderItemModal">
                        <i class="bi bi-plus-lg"></i> Add New Order Item
                    </button>
                </div>
            </div>
            
            <!-- Order Items Table -->
            <div class="table-responsive">
                <table class="table table-striped table-sm" id="orderItemsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Order Number</th>
                            <th>Item Description</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Order Items will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Add Order Item Modal -->
<div class="modal fade" id="addOrderItemModal" tabindex="-1" aria-labelledby="addOrderItemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addOrderItemModalLabel">Add New Order Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addOrderItemForm">
                    <div class="mb-3">
                        <label for="order_id" class="form-label">Order</label>
                        <select class="form-select" id="order_id" name="order_id" required>
                            <option value="">Select Order</option>
                            <!-- Options will be loaded via AJAX -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="item_description" class="form-label">Item Description</label>
                        <input type="text" class="form-control" id="item_description" name="item_description" required>
                    </div>
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="quantity" name="quantity" min="1" value="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="unit_price" class="form-label">Unit Price (₱)</label>
                        <input type="number" class="form-control" id="unit_price" name="unit_price" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="total_price" class="form-label">Total Price (₱)</label>
                        <input type="number" class="form-control" id="total_price" name="total_price" step="0.01" min="0" readonly>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Order Item</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Order Item Modal -->
<div class="modal fade" id="editOrderItemModal" tabindex="-1" aria-labelledby="editOrderItemModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editOrderItemModalLabel">Edit Order Item</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editOrderItemForm">
                    <input type="hidden" id="editOrderItemId" name="id">
                    <div class="mb-3">
                        <label for="editOrderId" class="form-label">Order</label>
                        <select class="form-select" id="editOrderId" name="order_id" required>
                            <option value="">Select Order</option>
                            <!-- Options will be loaded via AJAX -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editItemDescription" class="form-label">Item Description</label>
                        <input type="text" class="form-control" id="editItemDescription" name="item_description" required>
                    </div>
                    <div class="mb-3">
                        <label for="editQuantity" class="form-label">Quantity</label>
                        <input type="number" class="form-control" id="editQuantity" name="quantity" min="1" value="1" required>
                    </div>
                    <div class="mb-3">
                        <label for="editUnitPrice" class="form-label">Unit Price (₱)</label>
                        <input type="number" class="form-control" id="editUnitPrice" name="unit_price" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="editTotalPrice" class="form-label">Total Price (₱)</label>
                        <input type="number" class="form-control" id="editTotalPrice" name="total_price" step="0.01" min="0" readonly>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Order Item</button>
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
    // Load order items data
    loadOrderItems();
    
    // Calculate total price when quantity or unit price changes
    $('#quantity, #unit_price').on('change', function() {
        calculateTotalPrice();
    });
    
    $('#editQuantity, #editUnitPrice').on('change', function() {
        calculateEditTotalPrice();
    });
    
    // Add order item form submission
    $('#addOrderItemForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'api/order_items.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#addOrderItemModal').modal('hide');
                    $('#addOrderItemForm')[0].reset();
                    loadOrderItems();
                    showToast('Success', response.message, 'success');
                } else {
                    showToast('Error', response.message, 'error');
                }
            },
            error: function() {
                showToast('Error', 'Failed to add order item', 'error');
            }
        });
    });
    
    // Edit order item form submission
    $('#editOrderItemForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'api/order_items.php',
            type: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#editOrderItemModal').modal('hide');
                    loadOrderItems();
                    showToast('Success', response.message, 'success');
                } else {
                    showToast('Error', response.message, 'error');
                }
            },
            error: function() {
                showToast('Error', 'Failed to update order item', 'error');
            }
        });
    });
    
    // Load order items function
    function loadOrderItems() {
        $.ajax({
            url: 'api/order_items.php',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let rows = '';
                    response.data.forEach(function(item) {
                        rows += `<tr>
                            <td>${item.id}</td>
                            <td>${item.order_number}</td>
                            <td>${item.item_description}</td>
                            <td>${item.quantity}</td>
                            <td>₱${parseFloat(item.unit_price).toFixed(2)}</td>
                            <td>₱${parseFloat(item.total_price).toFixed(2)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="editOrderItem(${item.id})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteOrderItem(${item.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                    });
                    $('#orderItemsTable tbody').html(rows);
                    // Initialize DataTable
                    if (!$.fn.dataTable.isDataTable('#orderItemsTable')) {
                        $('#orderItemsTable').DataTable({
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
    
    // Edit order item function
    function editOrderItem(id) {
        $.ajax({
            url: `api/order_items.php?id=${id}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const item = response.data;
                    $('#editOrderItemId').val(item.id);
                    $('#editOrderId').val(item.order_id);
                    $('#editItemDescription').val(item.item_description);
                    $('#editQuantity').val(item.quantity);
                    $('#editUnitPrice').val(item.unit_price);
                    $('#editTotalPrice').val(item.total_price);
                    $('#editOrderItemModal').modal('show');
                } else {
                    showToast('Error', response.message, 'error');
                }
            }
        });
    }
    
    // Delete order item function
    function deleteOrderItem(id) {
        if (confirm('Are you sure you want to delete this order item?')) {
            $.ajax({
                url: `api/order_items.php?id=${id}`,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        loadOrderItems();
                        showToast('Success', response.message, 'success');
                    } else {
                        showToast('Error', response.message, 'error');
                    }
                }
            });
        }
    }
    
    // Calculate total price function
    function calculateTotalPrice() {
        const quantity = parseFloat($('#quantity').val()) || 0;
        const unitPrice = parseFloat($('#unit_price').val()) || 0;
        const total = quantity * unitPrice;
        $('#total_price').val(total.toFixed(2));
    }
    
    // Calculate edit total price function
    function calculateEditTotalPrice() {
        const quantity = parseFloat($('#editQuantity').val()) || 0;
        const unitPrice = parseFloat($('#editUnitPrice').val()) || 0;
        const total = quantity * unitPrice;
        $('#editTotalPrice').val(total.toFixed(2));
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