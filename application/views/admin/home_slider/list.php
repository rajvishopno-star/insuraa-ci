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

    .slider-logo-thumb {
        width: 100px;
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
        <h1>Manage Home Sliders</h1>
        <div style="position: absolute; right: 15px; top: 15px;">
            <a href="<?php echo base_url('admin/home-slider/create') ?>" class="btn btn-success"
                style="background-color: #4a7c2f; border-color: #3d6626; font-weight: 600;">
                <i class="fa fa-plus"></i> Add Home Slider
            </a>
        </div>
    </section>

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
                        <h3 class="box-title" style="font-weight: 600;">Home Sliders List</h3>
                    </div>
                    <div class="box-body">
                        <table id="manageTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 50px; text-align: center;">SL</th>
                                    <th style="text-align: center;">Logo</th>
                                    <th style="text-align: center;">Title</th>
                                  	<th style="text-align: center;">Description</th>
                                    <th style="text-align: center;">Link</th>
                                  	<th style="text-align: center; width: 70px;">Sort</th>


                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($sliders)): ?>
                                    <?php $sl = 1;
                                    foreach ($sliders as $row): ?>
                                        <tr>
                                            <td style="text-align: center; font-weight: 600;"><?php echo $sl++; ?>.</td>
                                            <td style="text-align: center;">
                                                <?php if (!empty($row['logo'])): ?>
                                                    <img src="<?php echo base_url($row['logo']); ?>" class="slider-logo-thumb"
                                                        alt="Logo">
                                                <?php else: ?>
                                                    &mdash;
                                                <?php endif; ?>
                                            </td>
                                            <td style="text-align: center;"><?php echo htmlspecialchars($row['title'] ?? ''); ?>
                                            </td>
                                          <td style="text-align: center;">
                                              <?php echo htmlspecialchars(mb_strimwidth($row['description'] ?? '', 0, 80, '...')); ?>
                                          </td>
                                            <td style="text-align: center;">
                                                <a href="<?php echo htmlspecialchars($row['link'] ?? '#'); ?>" target="_blank">
                                                    <?php echo htmlspecialchars($row['link'] ?? ''); ?>
                                                </a>
                                            </td>
                                        <td style="text-align: center;" data-order="<?php echo (int)($row['sort_order'] ?? 0); ?>">
                                              <input type="number" min="0"
                                                     class="form-control input-sm sort-input"
                                                     style="width: 80px; margin: 0 auto; text-align: center; font-weight: 600;"
                                                     data-id="<?php echo $row['id']; ?>"
                                                     data-old="<?php echo (int)($row['sort_order'] ?? 0); ?>"
                                                     value="<?php echo (int)($row['sort_order'] ?? 0); ?>">
                                          </td>

                                            <td style="text-align: center;">
                                                <div class="action-btns">
                                                    <a href="<?php echo base_url('admin/home-slider/edit/' . $row['id']); ?>"
                                                        class="btn btn-success"
                                                        style="background-color: #4a7c2f; border-color: #3d6626;">Edit</a>
                                                    <a href="javascript:void(0);" class="btn btn-danger btn-delete-slider"
                                                        data-url="<?php echo base_url('admin/home-slider/delete/' . $row['id']); ?>"
                                                        data-title="this slider">Delete</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center">No home sliders found.</td>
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
        var table = $('#manageTable').DataTable({
            'order': [[5, 'asc']],
            'columnDefs': [
                { 'orderable': false, 'targets': [0, 1, 6] }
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

        /* ---------- Inline sort order save ---------- */
        var csrfName = '<?php echo $this->security->get_csrf_token_name(); ?>';
        var csrfHash = '<?php echo $this->security->get_csrf_hash(); ?>';

        function saveSort($input) {
            var newVal = $.trim($input.val());
            var oldVal = String($input.attr('data-old'));

            if (newVal === oldVal) return;

            if (!/^\d+$/.test(newVal)) {
                toastr.error('Please enter a valid number.');
                $input.val(oldVal);
                return;
            }

            var postData = { id: $input.data('id'), sort_order: newVal };
            postData[csrfName] = csrfHash;

            $input.prop('disabled', true);

            $.ajax({
                url: '<?php echo base_url('admin/home-slider/update-sort'); ?>',
                type: 'POST',
                data: postData,
                dataType: 'json'
            }).done(function (res) {
                if (res.csrf_hash) csrfHash = res.csrf_hash;

                if (res.status === 'success') {
                    toastr.success(res.message);
                    $input.attr('data-old', newVal);
                    $input.closest('td').attr('data-order', newVal);
                    table.row($input.closest('tr')).invalidate('dom').draw(false);
                } else {
                    toastr.error(res.message || 'Something went wrong.');
                    $input.val(oldVal);
                }
            }).fail(function (xhr) {
                console.log(xhr.status, xhr.responseText);
                toastr.error('Server error (' + xhr.status + '). Please try again.');
                $input.val(oldVal);
            }).always(function () {
                $input.prop('disabled', false);
            });
        }

        $(document).on('change', '.sort-input', function () {
            saveSort($(this));
        });

        $(document).on('keydown', '.sort-input', function (e) {
            if (e.which === 13) {
                e.preventDefault();
                $(this).blur();
            }
        });

        /* ---------- Delete confirm ---------- */
        $(document).on('click', '.btn-delete-slider', function () {
            var deleteUrl = $(this).data('url');
            var title = $(this).data('title');

            Swal.fire({
                title: 'Delete this slider?',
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