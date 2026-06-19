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
                <h1 class="h2">Activity Logs</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <button type="button" class="btn btn-outline-secondary" id="refreshLogsBtn">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                    <button type="button" class="btn btn-outline-danger" id="clearLogsBtn">
                        <i class="bi bi-trash"></i> Clear Logs
                    </button>
                </div>
            </div>
            
            <!-- Activity Logs Table -->
            <div class="table-responsive">
                <table class="table table-striped table-sm" id="activityLogsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Details</th>
                            <th>IP Address</th>
                            <th>Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Activity Logs will be loaded via AJAX -->
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
<script>
$(document).ready(function() {
    // Load activity logs data
    loadActivityLogs();
    
    // Refresh logs button
    $('#refreshLogsBtn').on('click', function() {
        loadActivityLogs();
    });
    
    // Clear logs button
    $('#clearLogsBtn').on('click', function() {
        if (confirm('Are you sure you want to clear all activity logs? This action cannot be undone.')) {
            $.ajax({
                url: 'api/activity_logs.php',
                type: 'DELETE',
                success: function(response) {
                    if (response.success) {
                        loadActivityLogs();
                        showToast('Success', response.message, 'success');
                    } else {
                        showToast('Error', response.message, 'error');
                    }
                }
            });
        }
    });
    
    // Load activity logs function
    function loadActivityLogs() {
        $.ajax({
            url: 'api/activity_logs.php',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let rows = '';
                    response.data.forEach(function(log) {
                        rows += `<tr>
                            <td>${log.id}</td>
                            <td>${log.username}</td>
                            <td>${log.action}</td>
                            <td>${log.details || '-'}</td>
                            <td>${log.ip_address || '-'}</td>
                            <td>${log.created_at}</td>
                        </tr>`;
                    });
                    $('#activityLogsTable tbody').html(rows);
                    // Initialize DataTable
                    if (!$.fn.dataTable.isDataTable('#activityLogsTable')) {
                        $('#activityLogsTable').DataTable({
                            responsive: true,
                            pageLength: 10
                        });
                    }
                }
            }
        });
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