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
                <h1 class="h2">Notifications Management</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-outline-secondary me-2" id="markAllReadBtn">
                        <i class="bi bi-check-all"></i> Mark All as Read
                    </button>
                    <button type="button" class="btn btn-outline-danger" id="deleteAllReadBtn">
                        <i class="bi bi-trash"></i> Delete Read
                    </button>
                </div>
            </div>
            
            <!-- Notifications Table -->
            <div class="table-responsive">
                <table class="table table-striped table-sm" id="notificationsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Message</th>
                            <th>Is Read</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Notifications will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script>
$(document).ready(function() {
    // Load notifications data
    loadNotifications();
    
    // Mark all as read button
    $('#markAllReadBtn').on('click', function() {
        if (confirm('Are you sure you want to mark all notifications as read?')) {
            $.ajax({
                url: 'api/notifications.php',
                type: 'PUT',
                data: { action: 'mark_all_read' },
                success: function(response) {
                    if (response.success) {
                        loadNotifications();
                        showToast('Success', response.message, 'success');
                    } else {
                        showToast('Error', response.message, 'error');
                    }
                }
            });
        }
    });
    
    // Delete all read notifications button
    $('#deleteAllReadBtn').on('click', function() {
        if (confirm('Are you sure you want to delete all read notifications?')) {
            $.ajax({
                url: 'api/notifications.php',
                type: 'DELETE',
                data: { action: 'delete_read' },
                success: function(response) {
                    if (response.success) {
                        loadNotifications();
                        showToast('Success', response.message, 'success');
                    } else {
                        showToast('Error', response.message, 'error');
                    }
                }
            });
        }
    });
    
    // Load notifications function
    function loadNotifications() {
        $.ajax({
            url: 'api/notifications.php',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let rows = '';
                    response.data.forEach(function(notification) {
                        rows += `<tr class="${notification.is_read ? '' : 'table-active'}">
                            <td>${notification.id}</td>
                            <td>${notification.title}</td>
                            <td>${notification.message}</td>
                            <td><span class="badge bg-${notification.is_read ? 'secondary' : 'success'}">${notification.is_read ? 'Read' : 'Unread'}</span></td>
                            <td>${notification.created_at}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-${notification.is_read ? 'secondary' : 'success'} me-1" onclick="markAsRead(${notification.id})">
                                    <i class="bi bi-${notification.is_read ? 'unlock' : 'check-circle'}"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteNotification(${notification.id})">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                    });
                    $('#notificationsTable tbody').html(rows);
                    // Initialize DataTable
                    if (!$.fn.dataTable.isDataTable('#notificationsTable')) {
                        $('#notificationsTable').DataTable({
                            responsive: true,
                            pageLength: 10
                        });
                    }
                }
            }
        });
    }
    
    // Mark as read function
    function markAsRead(id) {
        $.ajax({
            url: `api/notifications.php?id=${id}`,
            type: 'PUT',
            success: function(response) {
                if (response.success) {
                    loadNotifications();
                    showToast('Success', response.message, 'success');
                } else {
                    showToast('Error', response.message, 'error');
                }
            }
        });
    }
    
    // Delete notification function
    function deleteNotification(id) {
        if (confirm('Are you sure you want to delete this notification?')) {
            $.ajax({
                url: `api/notifications.php?id=${id}`,
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        loadNotifications();
                        showToast('Success', response.message, 'success');
                    } else {
                        showToast('Error', response.message, 'error');
                    }
                }
            });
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