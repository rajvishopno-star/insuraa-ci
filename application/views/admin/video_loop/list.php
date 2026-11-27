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

    .insta-link-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 4px 10px;
        border-radius: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #e1306c;
        font-weight: 600;
        font-size: 13px;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }

    .insta-link-badge:hover {
        background: #fdf2f8;
        border-color: #f472b6;
        color: #be185d;
        transform: translateY(-1px);
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-active {
        background: #dcfce7;
        color: #15803d;
        border: 1px solid #86efac;
    }

    .status-inactive {
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
    }
</style>

<div class="content-wrapper">
    <section class="content-header" style="position: relative; padding: 15px 15px 0 15px;">
        <h1>Manage Video Loop (Instagram Reels)</h1>
        <div style="position: absolute; right: 15px; top: 15px;">
            <a href="<?php echo base_url('admin/video-loop/create') ?>" class="btn btn-success"
                style="background-color: #4a7c2f; border-color: #3d6626; font-weight: 600;">
                <i class="fa fa-plus"></i> Add New Reel
            </a>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12 col-xs-12">

                <?php if ($this->session->flashdata('success')): ?>
                    <div id="toast-success-msg" style="display:none;"><?php echo $this->session->flashdata('success'); ?></div>
                <?php elseif ($this->session->flashdata('error')): ?>
                    <div id="toast-error-msg" style="display:none;"><?php echo $this->session->flashdata('error'); ?></div>
                <?php endif; ?>

                <div class="box" style="margin-top: 15px;">
                    <div class="box-header" style="border-bottom: 1px solid #f4f4f4;">
                        <h3 class="box-title" style="font-weight: 600;">Video Reels List (Displaying on Homepage)</h3>
                    </div>
                    <div class="box-body">
                        <table id="manageTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 50px; text-align: center;">#</th>
                                    <th>Title / Label</th>
                                    <th>Instagram Reel URL</th>
                                    <th style="width: 100px; text-align: center;">Sort Order</th>
                                    <th style="width: 110px; text-align: center;">Status</th>
                                    <th style="width: 150px; text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($videos)): ?>
                                    <?php $sl = 1; foreach ($videos as $row): ?>
                                        <tr>
                                            <td style="text-align: center; font-weight: 600;"><?php echo $sl++; ?>.</td>
                                            <td>
                                                <strong><?php echo htmlspecialchars($row['title'] ?: 'Instagram Reel'); ?></strong>
                                            </td>
                                            <td>
                                                <a href="<?php echo htmlspecialchars($row['instagram_url']); ?>" target="_blank" rel="noopener noreferrer" class="insta-link-badge">
                                                    <i class="fa fa-instagram"></i>
                                                    <span><?php echo htmlspecialchars($row['instagram_url']); ?></span>
                                                    <i class="fa fa-external-link" style="font-size: 11px;"></i>
                                                </a>
                                            </td>
                                            <td style="text-align: center; font-weight: 600;">
                                                <span class="badge bg-gray" style="font-size: 13px;"><?php echo (int) $row['sort_order']; ?></span>
                                            </td>
                                            <td style="text-align: center;">
                                                <?php if (!empty($row['status'])): ?>
                                                    <span class="status-badge status-active">Active</span>
                                                <?php else: ?>
                                                    <span class="status-badge status-inactive">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: center;">
                                                <div class="action-btns">
                                                    <a href="<?php echo base_url('admin/video-loop/edit/' . $row['id']); ?>"
                                                        class="btn btn-success"
                                                        style="background-color: #4a7c2f; border-color: #3d6626;">
                                                        <i class="fa fa-pencil"></i> Edit
                                                    </a>
                                                    <a href="javascript:void(0);" class="btn btn-danger btn-delete-reel"
                                                        data-url="<?php echo base_url('admin/video-loop/delete/' . $row['id']); ?>">
                                                        <i class="fa fa-trash"></i> Delete
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 25px; color: #888;">
                                            No video reels found. Click <strong>"Add New Reel"</strong> above to add one.
                                        </td>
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

<!-- jQuery -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "timeOut": "4000"
        };

        var successMsg = $('#toast-success-msg').text().trim();
        var errorMsg = $('#toast-error-msg').text().trim();

        if (successMsg) {
            toastr.success(successMsg);
        }
        if (errorMsg) {
            toastr.error(errorMsg);
        }

        // Initialize DataTable if available
        if ($.fn.DataTable && $('#manageTable tbody tr td').length > 1) {
            $('#manageTable').DataTable({
                "pageLength": 25,
                "ordering": true
            });
        }

        // SweetAlert2 Delete Confirmation
        $(document).on('click', '.btn-delete-reel', function (e) {
            e.preventDefault();
            var deleteUrl = $(this).data('url');

            Swal.fire({
                title: 'Are you sure?',
                text: "This reel will be removed from the homepage carousel!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = deleteUrl;
                }
            });
        });
    });
</script>
