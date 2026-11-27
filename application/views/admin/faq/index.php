<?php
// application/views/admin/faq/index.php
// Main-content only view (sidebar/topbar come from admin_template wrapper).
// Expects: $faqs (array), $record (array|null), $title

$r = function ($key) use ($record) {
    return isset($record[$key]) ? $record[$key] : '';
};
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .dr-panel {
        background: #fff;
        border: 1px solid #ddd;
        margin-bottom: 22px;
        border-radius: 4px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .dr-panel-head {
        background: #29449C;
        color: #fff;
        text-align: center;
        font-weight: 600;
        padding: 12px;
        font-size: 20px;
        letter-spacing: .5px;
        border-top-left-radius: 3px;
        border-top-right-radius: 3px;
    }

    .dr-panel-body {
        padding: 20px;
    }

    .dr-label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 16px;
    }

    .dr-input {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 3px;
        font-size: 14px;
    }

    .dr-input.dr-invalid {
        border-color: #e3342f !important;
        background: #fff5f5;
    }

    .dr-btn {
        background: #29449C;
        color: #fff;
        border: none;
        padding: 10px 30px;
        border-radius: 4px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: background 0.15s ease;
    }

    .dr-btn:hover {
        background: #367fa9;
    }

    .dr-btn-cancel {
        background: #6c757d;
        color: #fff;
        border: none;
        padding: 10px 30px;
        border-radius: 4px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        margin-left: 10px;
    }

    .dr-btn-cancel:hover {
        background: #565e64;
    }

    .dr-error-msg {
        color: #e3342f;
        font-size: 12px;
        margin-top: 4px;
        display: none;
    }

    .dr-error-msg.dr-show {
        display: block;
    }

    .dr-textarea {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 3px;
        font-size: 14px;
        resize: vertical;
        min-height: 130px;
    }

    .dr-textarea.dr-invalid {
        border-color: #e3342f !important;
        background: #fff5f5;
    }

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
</style>

<script>
    $(document).ready(function () {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            newestOnTop: true,
            positionClass: "toast-top-right",
            timeOut: 3000,
            extendedTimeOut: 1000
        };

        <?php if ($this->session->flashdata('success')): ?>
            toastr.success('<?= trim(strip_tags($this->session->flashdata('success'))); ?>');
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            toastr.error('<?= trim(strip_tags($this->session->flashdata('error'))); ?>');
        <?php endif; ?>
    });
</script>

<div class="content-wrapper">
    <section class="content-header">
        <h1><?php echo $record ? 'Edit FAQ' : 'Manage FAQs'; ?></h1>
    </section>

    <section class="content">

        <!-- Add / Edit Form -->
        <form id="faqForm" action="<?php echo base_url('admin/faq/save'); ?>" method="post" novalidate>
            <input type="hidden" name="id" value="<?php echo $r('id'); ?>">

            <div class="dr-panel">
                <div class="dr-panel-head"><?php echo $record ? 'Edit FAQ' : 'Add New FAQ'; ?></div>
                <div class="dr-panel-body">
                    <label class="dr-label">Question :</label>
                    <input class="dr-input" type="text" name="question" id="question" required
                        placeholder="Enter Question" value="<?php echo htmlspecialchars($r('question')); ?>">
                    <div class="dr-error-msg" data-for="question">This field is required.</div>

                    <br>

                    <label class="dr-label">Answer :</label>
                    <textarea class="dr-textarea" name="answer" id="answer" required
                        placeholder="Enter Answer"><?php echo htmlspecialchars($r('answer')); ?></textarea>
                    <div class="dr-error-msg" data-for="answer">This field is required.</div>
                </div>
            </div>

            <div style="margin-bottom: 40px;">
                <button type="submit" class="dr-btn"><?php echo $record ? 'Update FAQ' : 'Save FAQ'; ?></button>
                <?php if ($record): ?>
                    <a href="<?php echo base_url('admin/faq'); ?>" class="dr-btn-cancel"
                        style="display:inline-block; text-decoration:none; text-align:center;">Cancel</a>
                <?php endif; ?>
            </div>
        </form>

        <!-- FAQ Listing -->
        <div class="dr-panel">
            <div class="dr-panel-head">FAQs List</div>
            <div class="dr-panel-body">
                <table id="manageTable" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th style="width: 50px; text-align: center;">SL</th>
                            <th style="text-align: center;">Question</th>
                            <th style="text-align: center;">Answer</th>
                            <th style="text-align: center; width: 150px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($faqs)): ?>
                            <?php $sl = 1;
                            foreach ($faqs as $row): ?>
                                <tr>
                                    <td style="text-align: center; font-weight: 600;"><?php echo $sl++; ?>.</td>
                                    <td><?php echo htmlspecialchars(mb_strimwidth($row['question'], 0, 80, '...')); ?></td>
                                    <td><?php echo htmlspecialchars(mb_strimwidth(strip_tags($row['answer']), 0, 100, '...')); ?>
                                    </td>
                                    <td style="text-align: center;">
                                        <div class="action-btns">
                                            <a href="<?php echo base_url('admin/faq/edit/' . $row['id']); ?>"
                                                class="btn btn-success"
                                                style="background-color: #4a7c2f; border-color: #3d6626;">Edit</a>
                                            <a href="javascript:void(0);" class="btn btn-danger btn-delete-faq"
                                                data-url="<?php echo base_url('admin/faq/delete/' . $row['id']); ?>"
                                                data-title="this FAQ">Delete</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center">No FAQs found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </section>
</div>
<script>
    $(document).ready(function () {

        // Delete confirmation (sauthi pehla bind karo, jethi biji koi error thi na atke)
        $(document).on('click', '.btn-delete-faq', function (e) {
            e.preventDefault();
            var deleteUrl = $(this).data('url');
            var title = $(this).data('title');

            Swal.fire({
                title: 'Delete this FAQ?',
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

        // DataTable (only if plugin available)
        if ($.fn.DataTable) {
            $('#manageTable').DataTable({
                'order': [],
                'columnDefs': [
                    { 'orderable': false, 'targets': [0, 3] }
                ]
            });
        }

        // Form validation (plain textarea, Summernote vagar)
        var form = document.getElementById('faqForm');
        if (form) {
            form.addEventListener('submit', function (e) {
                var firstInvalid = null;

                var qEl = document.getElementById('question');
                var qError = document.querySelector('.dr-error-msg[data-for="question"]');
                if (qEl.value.trim() === '') {
                    qEl.classList.add('dr-invalid');
                    if (qError) qError.classList.add('dr-show');
                    firstInvalid = firstInvalid || qEl;
                } else {
                    qEl.classList.remove('dr-invalid');
                    if (qError) qError.classList.remove('dr-show');
                }

                var aEl = document.getElementById('answer');
                var aError = document.querySelector('.dr-error-msg[data-for="answer"]');
                if (aEl.value.trim() === '') {
                    aEl.classList.add('dr-invalid');
                    if (aError) aError.classList.add('dr-show');
                    firstInvalid = firstInvalid || aEl;
                } else {
                    aEl.classList.remove('dr-invalid');
                    if (aError) aError.classList.remove('dr-show');
                }

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        }
    });
</script>