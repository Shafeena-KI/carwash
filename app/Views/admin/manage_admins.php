<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<div class="container-fluid py-4">
    <!-- Add Admin Card -->
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-semibold mb-4">
                Add New Admin User
            </h5>
            <form method="post" action="<?= site_url('admin/save-admin') ?>" id="adminForm">
                <input type="hidden" name="id" id="admin_id">
                <div class="row">
                    <!-- Name -->
                    <div class="col-md-3 mb-4">
                        <label class="form-label fw-semibold">Name *</label>
                        <input type="text" name="name" class="form-control custom-input" placeholder="Enter full name"
                            required>
                    </div>

                    <!-- Email -->
                    <div class="col-md-3 mb-4">
                        <label class="form-label fw-semibold">
                            Email *
                        </label>
                        <input type="email" name="email" class="form-control custom-input" placeholder="Enter email"
                            required>
                    </div>

                    <!-- Mobile -->
                    <div class="col-md-3 mb-4">
                        <label class="form-label fw-semibold">
                            Mobile
                        </label>
                        <input type="text" name="mobile" class="form-control custom-input"
                            placeholder="Enter mobile number">
                    </div>

                    <!-- Status -->
                    <div class="col-md-3 mb-4">
                        <label class="form-label fw-semibold">
                            Status
                        </label>
                        <select name="status" class="form-select custom-input">
                            <option value="1">
                                Active
                            </option>
                            <option value="0">
                                Inactive
                            </option>
                        </select>
                    </div>

                    <!-- Password -->
                    <div class="col-md-3 mb-4 position-relative">
                        <label class="form-label fw-semibold">
                            Password *
                        </label>
                        <input type="password" name="password" id="password" class="form-control custom-input pe-5"
                            placeholder="Enter password" autocomplete="new-password">
                        <span class="eye-icon" data-target="#password"
                            style="position:absolute; top:58%; right:15px; cursor:pointer; z-index:5;">

                            <i class="bi bi-eye-slash"></i>
                        </span>
                    </div>

                    <!-- Confirm Password -->
                    <div class="col-md-3 mb-4 position-relative">
                        <label class="form-label fw-semibold">
                            Confirm Password *
                        </label>
                        <input type="password" id="confirm_password" class="form-control custom-input pe-5"
                            placeholder="Confirm password" autocomplete="new-password">
                        <span class="eye-icon" data-target="#confirm_password"
                            style="position:absolute; top:58%; right:15px; cursor:pointer; z-index:5;">
                            <i class="bi bi-eye-slash"></i>
                        </span>
                        <small id="password_error" class="text-danger"></small>
                    </div>
                </div>
                <!-- Buttons -->
                <div class="d-flex justify-content-end gap-2 mt-3">
                    <button type="reset" class=" custom-input btn btn-secondary px-4 rounded-3">
                        Cancel
                    </button>
                    <button type="submit" class="custom-input btn btn-primary px-4 rounded-3">
                        Save
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Admin List Card -->
    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">
            <h5 class="fw-semibold mb-4">Admin List</h5>
            <!-- Filters -->
            <div class="row align-items-end mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Search by Name/Email
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="searchAdmin" class="form-control border-start-0"
                            placeholder="Search admins...">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">
                        Filter by Status
                    </label>
                    <select class="form-select" id="statusFilter">
                        <option> All Status</option>
                        <option>Active</option>
                        <option>Inactive</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button class="custom-input btn btn-secondary rounded-3">
                        <i class="bi bi-x-circle"></i>
                        Clear
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($admins as $admin): ?>
                            <tr>
                                <td><?= $admin['id'] ?></td>
                                <td><?= $admin['name'] ?></td>
                                <td><?= $admin['email'] ?></td>
                                <td><?= $admin['mobile'] ?></td>
                                <td><?php if ($admin['status'] == 1): ?>
                                        <span class="badge bg-success rounded-pill px-3">
                                            Active
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill px-3">
                                            Inactive
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d-m-Y', strtotime($admin['created_at'])) ?> </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="javascript:void(0)" class="text-primary editAdmin"
                                            data-id="<?= $admin['id'] ?>" data-name="<?= $admin['name'] ?>"
                                            data-email="<?= $admin['email'] ?>" data-mobile="<?= $admin['mobile'] ?>"
                                            data-status="<?= $admin['status'] ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <button type="button" class="border-0 bg-transparent text-danger p-0 deleteAdminBtn"
                                            data-id="<?= $admin['id'] ?>">
                                            <i class="bi bi-trash"></i>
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
</div>

<!-- GLOBAL ALERT MODAL -->
<div class="modal fade modal-alert" id="alertModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white" id="alertModalHeader">
                <h5 class="modal-title text-white" id="alertModalTitle">
                    Alert
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">
            </div>
            <div class="modal-body" id="alertModalBody">
                Message here
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>

<!-- DELETE CONFIRM MODAL -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h6 class="modal-title text-white">
                    Delete Admin
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal">
                </button>
            </div>
            <div class="modal-body text-center">
                Are you sure you want to delete this admin?
                <input type="hidden" id="deleteAdminId">
            </div>
            <div class="modal-footer justify-content-center">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button class="btn btn-danger" id="confirmDeleteBtn">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    body {
        background: #f4f6f9;
        font-family: 'Poppins', sans-serif;
    }

    .card {
        border-radius: 18px;
        background: #fff;
    }

    .card-body {
        padding: 30px;
    }

    h5 {
        font-size: 20px;
        color: #111827;
    }

    .form-label {
        font-size: 12px;
        margin-bottom: 8px;

    }

    .form-select {
        font-size: 12px;
        border-radius: 3px;
    }

    .form-control {
        font-size: 12px;

    }

    .custom-input {
        height: 35px;
        border-radius: 3px;
        border: 1px solid #d1d5db;
        padding-left: 10px;
        font-size: 12px;
    }

    .custom-input:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.15rem rgba(37, 99, 235, .15);
    }

    .password-icon {
        position: absolute;
        right: 15px;
        top: 15px;
        color: #6b7280;
        cursor: pointer;
    }

    .btn-primary {
        background: #4f8dfd;
        border: none;
        border-radius: 10px;
        padding: 10px 24px;
        font-weight: 600;
    }

    .btn-primary:hover {
        background: #2563eb;
    }

    .btn-secondary {
        border-radius: 10px;
        padding: 10px 24px;
        font-weight: 600;
    }

    .table {
        margin-top: 10px;
    }

    .table thead th {
        background: #f9fafb;
        color: #6b7280;
        font-size: 14px;
        font-weight: 600;
        border-bottom: 1px solid #e5e7eb;
    }

    .table tbody td {
        padding: 16px 10px;
        vertical-align: middle;
        font-size: 14px;
    }

    .badge {
        font-size: 12px;
        padding: 8px 14px;
    }

    .input-group-text {
        border-radius: 10px 0 0 10px;
    }

    .input-group .form-control {
        border-radius: 0 10px 10px 0;
    }

    .table-responsive {
        overflow-x: auto;
    }
</style>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Form Validation
    $('#adminForm').submit(function (e) {
        e.preventDefault();
        let password = $('#password').val();
        let confirmPassword = $('#confirm_password').val();
        let adminId = $('#admin_id').val();

        // Add mode validation
        if (adminId == '' && password == '') {
            $('#password_error').text('Password is required');
            return false;
        }
        // Password match validation
        if (password !== confirmPassword) {
            $('#password_error').text('Passwords do not match');
            return false;
        } else {
            $('#password_error').text('');
        }
        $.ajax({
            url: $(this).attr('action'),
            type: "POST",
            data: $(this).serialize(),
            success: function (response) {
                showModalAlert(
                    response.message,
                    'success',
                    'Success'
                );
            },
            error: function () {

                showModalAlert(
                    'Something went wrong',
                    'danger',
                    'Error'
                );
            }
        });
    });

    // Edit Admin Prefill
    $(document).on('click', '.editAdmin', function () {
        $('#admin_id').val($(this).data('id'));
        $('input[name="name"]').val($(this).data('name'));
        $('input[name="email"]').val($(this).data('email'));
        $('input[name="mobile"]').val($(this).data('mobile'));
        $('select[name="status"]').val($(this).data('status'));
        $('#password, #confirm_password')
            .val('********')
            .prop('disabled', true);
        $('html, body').animate({
            scrollTop: $(".card-body").offset().top
        }, 500);
    });

    // Enable Password Edit
    $('#password, #confirm_password').on('focus', function () {
        if ($(this).prop('disabled')) {
            $('#password, #confirm_password')
                .val('')
                .prop('disabled', false);
        }
    });

    // Toggle Password Eye
    $(document).on('click', '.eye-icon', function () {
        let input = $($(this).data('target'));
        let icon = $(this).find('i');
        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('bi-eye-slash')
                .addClass('bi-eye');
        } else {
            input.attr('type', 'password');
            icon.removeClass('bi-eye')
                .addClass('bi-eye-slash');
        }
    });

    // Open Delete Modal
    $(document).on('click', '.deleteAdminBtn', function () {
        let id = $(this).data('id');
        $('#deleteAdminId').val(id);
        let deleteModal = new bootstrap.Modal(
            document.getElementById('deleteConfirmModal')
        );
        deleteModal.show();
    });

    // Confirm Delete
    $('#confirmDeleteBtn').click(function () {

        let id = $('#deleteAdminId').val();
        $.ajax({
            url: "<?= site_url('admin/delete-admin') ?>",
            type: "POST",
            data: {
                id: id
            },
            success: function () {
                let deleteModalEl = document.getElementById('deleteConfirmModal');
                let deleteModal =
                    bootstrap.Modal.getInstance(deleteModalEl);
                deleteModal.hide();
                showModalAlert(
                    'Admin deleted successfully',
                    'success',
                    'Success'
                );
            },
            error: function () {
                showModalAlert(
                    'Something went wrong',
                    'danger',
                    'Error'
                );
            }
        });
    });

    // GLOBAL ALERT MODAL
    window.showModalAlert = function (message, type = 'danger', title = 'Alert') {
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open');
        $('body').css('padding-right', '');
        const modalEl = document.getElementById('alertModal');
        const headerEl = document.getElementById('alertModalHeader');
        const titleEl = document.getElementById('alertModalTitle');
        const bodyEl = document.getElementById('alertModalBody');
        // Reset Bootstrap background classes
        headerEl.classList.remove(
            'bg-success',
            'bg-danger',
            'bg-warning',
            'bg-info',
            'bg-primary'
        );

        // Apply color based on type
        if (type === 'success') {
            headerEl.classList.add('bg-success');
        } else if (type === 'danger') {
            headerEl.classList.add('bg-danger');
        } else if (type === 'warning') {
            headerEl.classList.add('bg-warning');
        } else if (type === 'info') {
            headerEl.classList.add('bg-info');
        } else {
            headerEl.classList.add('bg-primary');
        }
        titleEl.innerText = title;
        bodyEl.innerHTML = message;
        let alertModal = new bootstrap.Modal(modalEl);
        alertModal.show();
    };

</script>