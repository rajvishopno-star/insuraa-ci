<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
    .action-btns {
        display: flex;
        flex-wrap: nowrap;
        gap: 6px;
        justify-content: center;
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

    .feature-icon-thumb {
        width: 55px;
        height: 55px;
        object-fit: contain;
        border: 1px solid #eee;
        border-radius: 4px;
        background: #fafafa;
        padding: 3px;
    }
</style>

<div class="content-wrapper">
    <section class="content-header" style="position: relative; padding: 15px 15px 0 15px;">
        <h1>Manage Features</h1>
        <div style="position: absolute; right: 15px; top: 15px;">
            <a href="<?php echo base_url('admin/feature/create') ?>" class="btn btn-success"
                style="background-color: #4a7c2f; border-color: #3d6626; font-weight: 600;">
                <i class="fa fa-plus"></i> Add Feature
            </a>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12 col-xs-12">

                <?php if ($this->session->flashdata('success')): ?>
                    <div id="toast-success-msg" style="display:none;"><?php echo $this->session->flashdata('success'); ?>
                    </div>
                <?php elseif ($this->session->flashdata('error')): ?>
                    <div id="toast-error-msg" style="display:none;"><?php echo $this->session->flashdata('error'); ?></div>
                <?php endif; ?>

                <div class="box" style="margin-top: 15px;">
                    <div class="box-header" style="border-bottom: 1px solid #f4f4f4;">
                        <h3 class="box-title" style="font-weight: 600;">Features List</h3>
                    </div>
                    <div class="box-body">
                        <table id="manageTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 50px; text-align: center;">SL</th>
                                    <th style="text-align: center;">Icon</th>
                                    <th style="text-align: center;">Title</th>
                                    <th style="text-align: center;">Description</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($features)): ?>
                                    <?php $sl = 1;
                                    foreach ($features as $row): ?>
                                        <tr>
                                            <td style="text-align: center; font-weight: 600;"><?php echo $sl++; ?>.</td>
                                            <td style="text-align: center;">
                                                <?php if (!empty($row['icon'])): ?>
                                                    <img src="<?php echo base_url($row['icon']); ?>" class="feature-icon-thumb"
                                                        alt="Icon">
                                                <?php else: ?>
                                                    &mdash;
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: center;"><?php echo htmlspecialchars($row['title']); ?></td>
                                            <td><?php echo htmlspecialchars(mb_strimwidth($row['description'], 0, 80, '...')); ?>
                                            </td>
                                            <td style="text-align: center;">
                                                <div class="action-btns">
                                                    <a href="<?php echo base_url('admin/feature/edit/' . $row['id']); ?>"
                                                        class="btn btn-success"
                                                        style="background-color: #4a7c2f; border-color: #3d6626;">Edit</a>
                                                    <a href="javascript:void(0);" class="btn btn-danger btn-delete-feature"
                                                        data-url="<?php echo base_url('admin/feature/delete/' . $row['id']); ?>"
                                                        data-title="<?php echo htmlspecialchars($row['title']); ?>">Delete</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No features found.</td>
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

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(function () {
        $('#manageTable').DataTable({
            'order': [],
            'columnDefs': [
                { 'orderable': false, 'targets': [0, 1, 4] }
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

        if (successMsg) toastr.success(successMsg);
        if (errorMsg) toastr.error(errorMsg);

        $('.btn-delete-feature').on('click', function () {
            var deleteUrl = $(this).data('url');
            var title = $(this).data('title');

            Swal.fire({
                title: 'Delete this feature?',
                html: 'Are you sure you want to delete <b>' + title + '</b>? This action cannot be undone.',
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
    });
</script>