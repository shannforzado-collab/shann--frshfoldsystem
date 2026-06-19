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
                <h1 class="h2">Deliveries Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addDeliveryModal">
                        <i class="bi bi-plus-lg"></i> Add New Delivery
                    </button>
                </div>
            </div>
            
            <!-- Deliveries Table -->
            <div class="table-responsive">
                <table class="table table-striped table-sm" id="deliveriesTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Order Number</th>
                            <th>Customer</th>
                            <th>Driver Name</th>
                            <th>Vehicle Number</th>
                            <th>Pickup Time</th>
                            <th>Delivery Time</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Deliveries will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<!-- Add Delivery Modal -->
<div class="modal fade" id="addDeliveryModal" tabindex="-1" aria-labelledby="addDeliveryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDeliveryModalLabel">Add New Delivery</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addDeliveryForm">
                    <div class="mb-3">
                        <label for="order_id" class="form-label">Order</label>
                        <select class="form-select" id="order_id" name="order_id" required>
                            <option value="">Select Order</option>
                            <!-- Options will be loaded via AJAX -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="driver_name" class="form-label">Driver Name</label>
                        <input type="text" class="form-control" id="driver_name" name="driver_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="vehicle_number" class="form-label">Vehicle Number</label>
                        <input type="text" class="form-control" id="vehicle_number" name="vehicle_number">
                    </div>
                    <div class="mb-3">
                        <label for="pickup_time" class="form-label">Pickup Time</label>
                        <input type="datetime-local" class="form-control" id="pickup_time" name="pickup_time" required>
                    </div>
                    <div class="mb-3">
                        <label for="delivery_time" class="form-label">Delivery Time</label>
                        <input type="datetime-local" class="form-control" id="delivery_time" name="delivery_time">
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="Scheduled">Scheduled</option>
                            <option value="Picked Up">Picked Up</option>
                            <option value="In Process">In Process</option>
                            <option value="Ready for Delivery">Ready for Delivery</option>
                            <option value="Delivered">Delivered</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Save Delivery</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Edit Delivery Modal -->
<div class="modal fade" id="editDeliveryModal" tabindex="-1" aria-labelledby="editDeliveryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editDeliveryModalLabel">Edit Delivery</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editDeliveryForm">
                    <input type="hidden" id="editDeliveryId" name="id">
                    <div class="mb-3">
                        <label for="editOrderId" class="form-label">Order</label>
                        <select class="form-select" id="editOrderId" name="order_id" required>
                            <option value="">Select Order</option>
                            <!-- Options will be loaded via AJAX -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editDriverName" class="form-label">Driver Name</label>
                        <input type="text" class="form-control" id="editDriverName" name="driver_name" required>
                    </div>
                    <div class="mb-3">
                        <label for="editVehicleNumber" class="form-label">Vehicle Number</label>
                        <input type="text" class="form-control" id="editVehicleNumber" name="vehicle_number">
                    </div>
                    <div class="mb-3">
                        <label for="editPickupTime" class="form-label">Pickup Time</label
                        <input type="datetime-local" class="form-control" id="editPickupTime" name="pickup_time" required>
                    </div>
                    <div class="mb-3">
                        <label for="editDeliveryTime" class="form-label">Delivery Time</label>
                        <input type="datetime-local" class="form-control" id="editDeliveryTime" name="delivery_time">
                    </div>
                    <div class="mb-3">
                        <label for="editStatus" class="form-label">Status</label>
                        <select class="form-select" id="editStatus" name="status" required>
                            <option value="Scheduled">Scheduled</option>
                            <option value="Picked Up">Picked Up</option>
                            <option value="In Process">In Process</option>
                            <option value="Ready for Delivery">Ready for Delivery</option>
                            <option value="Delivered">Delivered</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editNotes" class="form-label">Notes</label>
                        <textarea class="form-control" id="editNotes" name="notes" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Delivery</button>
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
    // Load deliveries data
    loadDeliveries();
    
    // Add delivery form submission
    $('#addDeliveryForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'api/deliveries.php',
            type: 'POST',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#addDeliveryModal').modal('hide');
                    $('#addDeliveryForm')[0].reset();
                    loadDeliveries();
                    showToast('Success', response.message, 'success');
                } else {
                    showToast('Error', response.message, 'error');
                }
            },
            error: function() {
                showToast('Error', 'Failed to add delivery', 'error');
            }
        });
    });
    
    // Edit delivery form submission
    $('#editDeliveryForm').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: 'api/deliveries.php',
            type: 'PUT',
            data: $(this).serialize(),
            success: function(response) {
                if (response.success) {
                    $('#editDeliveryModal').modal('hide');
                    loadDeliveries();
                    showToast('Success', response.message, 'success');
                } else {
                    showToast('Error', response.message, 'error');
                }
            },
            error: function() {
                showToast('Error', 'Failed to update delivery', 'error');
            }
        });
    });
    
    // Load deliveries function
    function loadDeliveries() {
        $.ajax({
            url: 'api/deliveries.php',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let rows = '';
                    response.data.forEach(function(delivery) {
                        rows += `<tr>
                            <td>${delivery.id}</td>
                            <td>${delivery.order_number}</td>
                            <td>${delivery.customer_first_name} ${delivery.customer_last_name}</td>
                            <td>${delivery.driver_name}</td>
                            <td>${delivery.vehicle_number || '-'}</td>
                            <td>${delivery.pickup_time}</td>
                            <td>${delivery.delivery_time || '-'}</td>
                            <td><span class="badge bg-${getDeliveryStatusBadgeClass(delivery.status)}">${delivery.status}</span></td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary me-1" onclick="editDelivery(${delivery.id})">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteDelivery(${delivery.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                    });
                    $('#deliveriesTable tbody').html(rows);
                    // Initialize DataTable
                    if (!$.fn.dataTable.isDataTable('#deliveriesTable')) {
                        $('#deliveriesTable').DataTable({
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
    
    // Edit delivery function
    function editDelivery(id) {
        $.ajax({
            url: `api/deliveries.php?id=${id}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const delivery = response.data;
                    $('#editDeliveryId').val(delivery.id);
                    $('#editOrderId').val(delivery.order_id);
                    $('#editDriverName').val(delivery.driver_name);
                    $('#editVehicleNumber').val(delivery.vehicle_number || '');
                    $('#editPickupTime').val(delivery.pickup_time.substring(0, 16)); // Format for datetime-local
                    $('#editDeliveryTime').val(delivery.delivery_time ? delivery.delivery_time.substring(0, 16) : '');
                    $('#editStatus').val(delivery.status);
                    $('#editNotes').val(delivery.notes || '');
                    $('#editDeliveryModal').modal('show');
                } else {
                    showToast('Error', response.message, 'error');
                }
            }
        });
    }
    
    // Delete delivery function
    function deleteDelivery(id) {
        if (confirm('Are you sure you want to delete this delivery?')) {
            $.ajax({
                url: `api/deliveries.php?id=${id}`,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        loadDeliveries();
                        showToast('Success', response.message, 'success');
                    } else {
                        showToast('Error', response.message, 'error');
                    }
                }
            });
        }
    }
    
    // Helper function for badge classes
    function getDeliveryStatusBadgeClass(status) {
        switch(status) {
            case 'Delivered': return 'success';
            case 'Ready for Delivery': return 'info';
            case 'In Process': return 'primary';
            case 'Picked Up': return 'secondary';
            default: return 'dark';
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