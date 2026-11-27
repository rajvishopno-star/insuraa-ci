<?php
// application/views/admin/policy/form.php
// Main-content only view (sidebar/topbar come from admin_template wrapper).
// Expects: $record (array|null), $title

$r = function ($key) use ($record) {
    return isset($record[$key]) ? $record[$key] : '';
};
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link href="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/summernote/0.8.20/summernote-lite.min.js"></script>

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

    .dr-error-msg {
        color: #e3342f;
        font-size: 12px;
        margin-top: 4px;
        display: none;
    }

    .dr-error-msg.dr-show {
        display: block;
    }

    .note-editor.dr-invalid {
        outline: 1px solid #e3342f;
    }

    .note-editor {
        border: 1px solid #ccc !important;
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
        <h1>Policy Settings</h1>
    </section>

    <section class="content">
        <form id="policyForm" action="<?php echo base_url('admin/policy/save'); ?>" method="post" novalidate>
            <input type="hidden" name="id" value="<?php echo $r('id'); ?>">

            <!-- Privacy Policy -->
            <div class="dr-panel">
                <div class="dr-panel-head">Privacy Policy</div>
                <div class="dr-panel-body">
                    <label class="dr-label">Content :</label>
                    <textarea class="ckeditor-field" name="privacy_policy" id="privacy_policy"
                        required><?php echo $r('privacy_policy'); ?></textarea>
                    <div class="dr-error-msg" data-for="privacy_policy">This field is required.</div>
                </div>
            </div>

            <!-- Terms & Conditions -->
            <div class="dr-panel">
                <div class="dr-panel-head">Terms &amp; Conditions</div>
                <div class="dr-panel-body">
                    <label class="dr-label">Content :</label>
                    <textarea class="ckeditor-field" name="termandcondition" id="termandcondition"
                        required><?php echo $r('termandcondition'); ?></textarea>
                    <div class="dr-error-msg" data-for="termandcondition">This field is required.</div>
                </div>
            </div>

            <!-- Refund & Cancellation Policy -->
            <div class="dr-panel">
                <div class="dr-panel-head">Refund &amp; Cancellation Policy</div>
                <div class="dr-panel-body">
                    <label class="dr-label">Content :</label>
                    <textarea class="ckeditor-field" name="refund_and_cancellationpolicy"
                        id="refund_and_cancellationpolicy"
                        required><?php echo $r('refund_and_cancellationpolicy'); ?></textarea>
                    <div class="dr-error-msg" data-for="refund_and_cancellationpolicy">This field is required.</div>
                </div>
            </div>

            <!-- Data Security Policy -->
            <div class="dr-panel">
                <div class="dr-panel-head">Data Security Policy</div>
                <div class="dr-panel-body">
                    <label class="dr-label">Content :</label>
                    <textarea class="ckeditor-field" name="datasecuritypolicy" id="datasecuritypolicy"
                        required><?php echo $r('datasecuritypolicy'); ?></textarea>
                    <div class="dr-error-msg" data-for="datasecuritypolicy">This field is required.</div>
                </div>
            </div>

            <div style="margin-bottom: 40px;">
                <button type="submit" class="dr-btn">Save Changes</button>
            </div>
        </form>
    </section>
</div>

<script>
    // Initialize Summernote on every field with class "ckeditor-field".
    $(document).ready(function () {
        $('.ckeditor-field').summernote({
            height: 250,
            toolbar: [
                ['style', ['style']],
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['fontname', ['fontname']],
                ['color', ['color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['table', ['table']],
                ['insert', ['link', 'picture', 'hr']],
                ['view', ['fullscreen', 'codeview', 'help']]
            ]
        });

        var form = document.getElementById('policyForm');
        if (!form) return;

        form.addEventListener('submit', function (e) {
            var firstInvalidId = null;

            document.querySelectorAll('.ckeditor-field').forEach(function (el) {
                var value = $(el).summernote('code').replace(/<[^>]*>/g, '').trim();
                var errorEl = document.querySelector('.dr-error-msg[data-for="' + el.id + '"]');
                var editorBox = $(el).next('.note-editor');

                if (value === '') {
                    if (errorEl) errorEl.classList.add('dr-show');
                    editorBox.addClass('dr-invalid');
                    if (!firstInvalidId) firstInvalidId = el.id;
                } else {
                    if (errorEl) errorEl.classList.remove('dr-show');
                    editorBox.removeClass('dr-invalid');
                }
            });

            if (firstInvalidId) {
                e.preventDefault();
                var target = $('#' + firstInvalidId).next('.note-editor');
                if (target.length) target[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    });
</script>