<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    .action-btns {
        display: flex;
        flex-wrap: nowrap;
        gap: 6px;
    }

    .action-btns .btn {
        white-space: nowrap;
        padding: 5px 12px;
        font-size: 13px;
        font-weight: 600;
    }

    table.table td {
        vertical-align: middle;
    }

    .btn-success:hover {
        background-color: red;
    }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header" style="position: relative; padding: 15px 15px 0 15px;">
        <h1>
            Manage Dynamic Pages
        </h1>
        <div style="position: absolute; right: 15px; top: 15px;">
            <a href="<?php echo base_url('admin/dynamic-route/create') ?>" class="btn btn-success"
                style="background-color: #4a7c2f; border-color: #3d6626; font-weight: 600;">
                <i class="fa fa-plus"></i> Add Dynamic Page
            </a>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12 col-xs-12">

                <!-- Flash messages shown as toasts -->
                <?php if ($this->session->flashdata('success')): ?>
                    <div id="toast-success-msg" style="display:none;"><?php echo $this->session->flashdata('success'); ?>
                    </div>
                    <?php $this->session->unset_userdata('success'); ?>
                <?php elseif ($this->session->flashdata('error')): ?>
                    <div id="toast-error-msg" style="display:none;"><?php echo $this->session->flashdata('error'); ?></div>
                    <?php $this->session->unset_userdata('error'); ?>
                <?php endif; ?>

                <div class="box" style="margin-top: 15px;">
                    <div class="box-header" style="border-bottom: 1px solid #f4f4f4;">
                        <h3 class="box-title" style="font-weight: 600;">Dynamic Pages List</h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="manageTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 50px; text-align: center;">SL</th>
                                    <th>Title</th>
                                    <th>Sub Title</th>
                                    <th>Route Name</th>
                                    <th style="width: 300px; text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($routes)): ?>
                                    <?php $sl = 1;
                                    foreach ($routes as $row): ?>
                                        <tr>
                                            <td style="text-align: center; font-weight: 600;"><?php echo $sl++; ?>.</td>
                                            <td><?php echo htmlspecialchars($row['title1'] ?? ''); ?></td>
                                            <td><?php echo htmlspecialchars($row['sub_title1'] ?? ''); ?></td>
                                            <td><code><?php echo htmlspecialchars($row['route_name'] ?? ''); ?></code></td>
                                            <td style="text-align: center;">
                                                <div class="action-btns" style="justify-content: center;">
                                                    <a href="<?php echo base_url('admin/dynamic-route/edit/' . $row['id']); ?>"
                                                        class="btn btn-success"
                                                        style="background-color: #4a7c2f; border-color: #3d6626;">Edit</a>
                                                    <a href="javascript:void(0);" class="btn btn-danger btn-delete-route"
                                                        data-url="<?php echo base_url('admin/dynamic-route/delete/' . $row['id']); ?>"
                                                        data-title="<?php echo htmlspecialchars($row['title1'] ?? 'this route'); ?>">Delete</a>
                                                    <a href="<?php echo base_url($row['route_name']); ?>"
                                                        class="btn btn-default"
                                                        style="background-color: #6c757d; border-color: #6c757d; color: #fff;"
                                                        target="_blank">Preview</a>
                                                    <a href="javascript:void(0);" class="btn btn-primary btn-copy-route"
                                                        style="background-color: #2f6fa7; border-color: #255a87;"
                                                        data-id="<?php echo $row['id']; ?>"
                                                        data-title="<?php echo htmlspecialchars($row['title1'] ?? ''); ?>">
                                                        <i class="fa fa-copy"></i> Copy
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No dynamic pages found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<!-- /.content-wrapper -->

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(function () {
        // Initialize DataTables
        $('#manageTable').DataTable({
            'order': [],
            'columnDefs': [
                { 'orderable': false, 'targets': [0, 4] }
            ]
        });

        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: 3500
        };

        var successMsg = $('#toast-success-msg').length ? $('#toast-success-msg').text().trim() : '';
        var errorMsg = $('#toast-error-msg').length ? $('#toast-error-msg').text().trim() : '';

        if (successMsg) {
            toastr.success(successMsg);
        }
        if (errorMsg) {
            toastr.error(errorMsg);
        }

        // SweetAlert2 confirmation before delete
        $('.btn-delete-route').on('click', function () {
            var deleteUrl = $(this).data('url');
            var pageTitle = $(this).data('title');

            Swal.fire({
                title: 'Delete this page?',
                html: 'Are you sure you want to delete <b>' + pageTitle + '</b>? This action cannot be undone.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dd4b39',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it',
                cancelButtonText: 'Cancel',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });

        // Copy / Duplicate a page — ask for a new Title, then POST it to
        // the copy() controller action, which clones the whole record.
        $('.btn-copy-route').on('click', function () {
            var id = $(this).data('id');
            var oldTitle = $(this).data('title');
            var copyUrl = "<?php echo base_url('admin/dynamic-route/copy/'); ?>" + id;

            Swal.fire({
                title: 'Duplicate this page',
                text: 'Enter a title for the new copy. Everything else will be duplicated as-is.',
                input: 'text',
                inputValue: (oldTitle ? oldTitle + ' (Copy)' : ''),
                inputPlaceholder: 'Enter Title',
                showCancelButton: true,
                confirmButtonColor: '#2f6fa7',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Duplicate',
                cancelButtonText: 'Cancel',
                reverseButtons: true,
                inputValidator: function (value) {
                    if (!value || !value.trim()) {
                        return 'Please enter a title.';
                    }
                }
            }).then(function (result) {
                if (result.isConfirmed) {
                    var form = document.createElement('form');
                    form.method = 'POST';
                    form.action = copyUrl;

                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'new_title';
                    input.value = result.value.trim();
                    form.appendChild(input);

                    document.body.appendChild(form);
                    form.submit();
                }
            });
        });
    });
</script>