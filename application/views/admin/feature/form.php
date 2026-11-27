<?php
// application/views/admin/feature/form.php
// Main-content only view (sidebar/topbar come from admin_template wrapper).
// Expects: $record (array|null), $title
?>
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
<?php
$r = function ($key) use ($record) {
    return isset($record[$key]) ? htmlspecialchars($record[$key]) : '';
};

$existing_icon = !empty($record['icon']) ? base_url($record['icon']) : '';
?>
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

    .dr-hint {
        font-weight: 400;
        color: #888;
        font-size: 12px;
    }

    .dr-input,
    .dr-textarea {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 3px;
        font-size: 14px;
    }

    .dr-textarea {
        resize: vertical;
        min-height: 90px;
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

    /* --- image preview --- */
    .dr-file-field {
        margin-bottom: 4px;
    }

    .dr-preview-box {
        border: 1px dashed #ccc;
        border-radius: 4px;
        background: #fff;
        padding: 8px;
        margin-bottom: 8px;
        display: inline-block;
    }

    .dr-preview-box img.preview {
        width: 90px;
        height: 90px;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }

    /* --- validation errors --- */
    .dr-input.dr-invalid,
    .dr-textarea.dr-invalid {
        border-color: #e3342f !important;
        background: #fff5f5;
    }

    .dr-file-field.dr-invalid .dr-preview-box,
    .dr-file-field.dr-invalid input[type="file"] {
        outline: 1px solid #e3342f;
    }

    .dr-error-msg {
        color: #e3342f;
        font-size: 12px;
        margin-top: 4px;
        display: none;
        opacity: 1;
        transition: opacity 0.4s ease;
    }

    .dr-error-msg.dr-show {
        display: block;
    }

    .dr-error-msg.dr-fade-out {
        opacity: 0;
    }
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1><?php echo $record ? 'Edit Feature' : 'Add Feature'; ?></h1>
    </section>

    <section class="content">
        <?php if ($this->session->flashdata('error')): ?>
            <div id="toast-error-msg" style="display:none;"><?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
            <div id="toast-success-msg" style="display:none;"><?php echo $this->session->flashdata('success'); ?></div>
        <?php endif; ?>

        <form id="featureForm" action="<?php echo base_url('admin/feature/save'); ?>" method="post"
            enctype="multipart/form-data" novalidate>
            <input type="hidden" name="id" value="<?php echo $r('id'); ?>">

            <div class="dr-panel">
                <div class="dr-panel-head">Feature Details</div>
                <div class="dr-panel-body">

                    <div class="dr-file-field">
                        <label class="dr-label">Icon : <span class="dr-hint">(Recommended Size : 80 * 80)</span></label>
                        <div class="dr-preview-box" id="box_preview_icon"
                            style="<?php echo $existing_icon ? '' : 'display:none'; ?>">
                            <img id="preview_icon" class="preview" src="<?php echo $existing_icon; ?>">
                        </div>
                        <input type="file" name="icon" accept="image/*" onchange="drPreviewImage(this, 'preview_icon')"
                            <?php echo $existing_icon ? '' : 'required'; ?>>
                    </div>
                    <br>

                    <label class="dr-label">Title :</label>
                    <input class="dr-input" required type="text" name="title" placeholder="Enter Feature Title"
                        value="<?php echo $r('title'); ?>">
                    <br><br>

                    <label class="dr-label">Description :</label>
                    <textarea class="dr-textarea" required name="description"
                        placeholder="Enter Feature Description"><?php echo $r('description'); ?></textarea>
                </div>
            </div>

            <div style="margin-bottom: 40px;">
                <button type="submit" class="dr-btn">Save Changes</button>
            </div>
        </form>
    </section>
</div>

<script>
    // Live-previews the chosen icon before upload.
    function drPreviewImage(input, previewId) {
        if (!input.files || !input.files[0]) return;
        var img = document.getElementById(previewId);
        var box = document.getElementById('box_' + previewId);
        var reader = new FileReader();
        reader.onload = function (e) {
            img.src = e.target.result;
            if (box) box.style.display = 'inline-block';
        };
        reader.readAsDataURL(input.files[0]);
    }

    function drGetErrorEl(field) {
        var next = field.nextElementSibling;
        if (next && next.classList && next.classList.contains('dr-error-msg')) {
            return next;
        }
        var msg = document.createElement('div');
        msg.className = 'dr-error-msg';
        msg.textContent = 'This field is required.';
        field.insertAdjacentElement('afterend', msg);
        return msg;
    }

    var drAutoHideTimers = new WeakMap();

    function drShowError(field, text, autoHide) {
        field.classList.add('dr-invalid');
        var msg = drGetErrorEl(field);
        if (text) msg.textContent = text;
        msg.classList.remove('dr-fade-out');
        msg.classList.add('dr-show');

        var existingTimer = drAutoHideTimers.get(msg);
        if (existingTimer) {
            clearTimeout(existingTimer);
            drAutoHideTimers.delete(msg);
        }

        if (autoHide) {
            var timer = setTimeout(function () {
                msg.classList.add('dr-fade-out');
                setTimeout(function () {
                    msg.classList.remove('dr-show', 'dr-fade-out');
                    field.classList.remove('dr-invalid');
                }, 400);
                drAutoHideTimers.delete(msg);
            }, 3000);
            drAutoHideTimers.set(msg, timer);
        }
    }

    function drClearError(field) {
        field.classList.remove('dr-invalid');
        var next = field.nextElementSibling;
        if (next && next.classList && next.classList.contains('dr-error-msg')) {
            next.classList.remove('dr-show', 'dr-fade-out');
            var pendingTimer = drAutoHideTimers.get(next);
            if (pendingTimer) {
                clearTimeout(pendingTimer);
                drAutoHideTimers.delete(next);
            }
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        toastr.options = {
            closeButton: true,
            progressBar: true,
            newestOnTop: true,
            positionClass: "toast-top-right",
            timeOut: 4000
        };

        var errorEl = document.getElementById('toast-error-msg');
        var successEl = document.getElementById('toast-success-msg');
        if (errorEl) {
            toastr.error(errorEl.textContent.trim());
        }
        if (successEl) {
            toastr.success(successEl.textContent.trim());
        }

        var form = document.getElementById('featureForm');
        if (!form) return;

        var requiredFields = form.querySelectorAll('[required]');

        requiredFields.forEach(function (field) {
            var evt = (field.type === 'file') ? 'change' : 'input';
            field.addEventListener(evt, function () {
                if (field.type === 'file') {
                    if (field.files && field.files.length > 0) drClearError(field);
                } else if (field.value.trim() !== '') {
                    drClearError(field);
                }
            });
        });

        form.addEventListener('submit', function (e) {
            var firstInvalid = null;

            requiredFields.forEach(function (field) {
                var isEmpty = (field.type === 'file')
                    ? !(field.files && field.files.length > 0)
                    : field.value.trim() === '';

                if (isEmpty) {
                    var isImageField = (field.type === 'file');
                    drShowError(
                        field,
                        isImageField ? 'Please choose an image.' : 'This field is required.',
                        isImageField
                    );
                    if (!firstInvalid) firstInvalid = field;
                } else {
                    drClearError(field);
                }
            });

            if (firstInvalid) {
                e.preventDefault();
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus({ preventScroll: true });
            }
        });
    });
</script>