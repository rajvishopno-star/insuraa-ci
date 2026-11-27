<?php
// application/views/admin/customer_mobile_app/form.php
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

// Decode existing images (JSON array of paths) for the gallery preview.
$existing_images = [];
if (!empty($record['images'])) {
    $decoded = json_decode($record['images'], true);
    if (is_array($decoded)) $existing_images = $decoded;
}
?>
<!-- Summernote CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">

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

    .dr-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 15px;
    }

    .dr-col {
        flex: 1;
        min-width: 220px;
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

    .dr-input {
        width: 100%;
        padding: 8px 10px;
        border: 1px solid #ccc;
        border-radius: 3px;
        font-size: 14px;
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

    /* --- image gallery --- */
    .dr-gallery {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 14px;
        margin-bottom: 16px;
    }

    .dr-gallery-item {
        position: relative;
        border: 1px solid #eee;
        border-radius: 6px;
        background: #fafafa;
        padding: 8px;
        text-align: center;
    }

    .dr-gallery-item img {
        width: 100%;
        height: 90px;
        object-fit: contain;
        display: block;
    }

    .dr-gallery-item .dr-gallery-tag {
        position: absolute;
        top: 4px;
        left: 4px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 2px 6px;
        border-radius: 3px;
        background: rgba(0, 0, 0, 0.55);
        color: #fff;
    }

    .dr-gallery-cancel {
        position: absolute;
        top: -8px;
        right: -8px;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: none;
        background: #e3342f;
        color: #fff;
        font-size: 14px;
        line-height: 1;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
    }

    .dr-gallery-cancel:hover {
        background: #c42a23;
    }

    /* --- validation errors --- */
    .dr-input.dr-invalid {
        border-color: #e3342f !important;
        background: #fff5f5;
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

    /* --- toaster --- */
    #drToastContainer {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 99999;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .dr-toast {
        min-width: 280px;
        max-width: 360px;
        background: #28a745;
        color: #fff;
        padding: 14px 40px 14px 16px;
        border-radius: 6px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.18);
        display: flex;
        align-items: flex-start;
        gap: 10px;
        position: relative;
        font-size: 14px;
        opacity: 0;
        transform: translateX(40px);
        transition: opacity 0.35s ease, transform 0.35s ease;
        overflow: hidden;
    }

    .dr-toast.dr-toast-show {
        opacity: 1;
        transform: translateX(0);
    }

    .dr-toast.dr-toast-hide {
        opacity: 0;
        transform: translateX(40px);
    }

    .dr-toast-close {
        position: absolute;
        top: 8px;
        right: 10px;
        background: none;
        border: none;
        color: #fff;
        font-size: 16px;
        cursor: pointer;
        opacity: 0.85;
    }

    .dr-toast-progress {
        position: absolute;
        left: 0;
        bottom: 0;
        height: 3px;
        background: rgba(255, 255, 255, 0.6);
        width: 100%;
        animation: drToastProgress 3s linear forwards;
    }

    @keyframes drToastProgress {
        from { width: 100%; }
        to { width: 0%; }
    }
</style>

<div id="drToastContainer"></div>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Customer Mobile App</h1>
    </section>

    <section class="content">
        <?php if ($this->session->flashdata('error')): ?>
            <div id="toast-error-msg" style="display:none;"><?php echo $this->session->flashdata('error'); ?></div>
            <?php $this->session->unset_userdata('error'); ?>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
            <div id="toast-success-msg" style="display:none;"><?php echo $this->session->flashdata('success'); ?></div>
            <?php $this->session->unset_userdata('success'); ?>
        <?php endif; ?>

        <form id="appForm" action="<?php echo base_url('admin/customer-mobile-app/save'); ?>" method="post"
            enctype="multipart/form-data" novalidate>
            <input type="hidden" name="id" value="<?php echo $r('id'); ?>">

            <!-- Images -->
            <div class="dr-panel">
                <div class="dr-panel-head">App Screenshots / Images</div>
                <div class="dr-panel-body">

                    <label class="dr-label">Images : <span class="dr-hint">(click × on any image to remove it —
                            you can also select multiple new files at once, Recommended Size : 400 * 800)</span></label>

                    <div class="dr-gallery" id="imageGallery">
                        <?php foreach ($existing_images as $img): ?>
                            <div class="dr-gallery-item" data-existing="<?php echo htmlspecialchars($img); ?>">
                                <span class="dr-gallery-tag">Saved</span>
                                <button type="button" class="dr-gallery-cancel" aria-label="Remove image"
                                    onclick="drRemoveExistingImage(this)">&times;</button>
                                <img src="<?php echo base_url($img); ?>" alt="Image">
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Hidden checkboxes get added here when an existing image is removed -->
                    <div id="removeImagesInputs"></div>

                    <input type="file" name="images[]" id="newImagesInput" accept="image/*" multiple
                        <?php echo empty($existing_images) ? 'required' : ''; ?> style="margin-top:10px;">
                </div>
            </div>

            <!-- Content -->
            <div class="dr-panel">
                <div class="dr-panel-head">Content</div>
                <div class="dr-panel-body">
                    <label class="dr-label">Title :</label>
                    <input class="dr-input" required type="text" name="title" placeholder="Enter Title"
                        value="<?php echo $r('title'); ?>">
                    <br><br>

                    <label class="dr-label">Subtitle :</label>
                    <input class="dr-input" required type="text" name="subtitle" placeholder="Enter Subtitle"
                        value="<?php echo $r('subtitle'); ?>">
                    <br><br>

                    <label class="dr-label">Description :</label>
                    <textarea class="dr-input" required name="description" id="descriptionEditor"
                        placeholder="Enter Description"><?php echo isset($record['description']) ? $record['description'] : ''; ?></textarea>
                </div>
            </div>

            <!-- Store Links -->
            <div class="dr-panel">
                <div class="dr-panel-head">Store Links</div>
                <div class="dr-panel-body">
                    <div class="dr-row">
                        <div class="dr-col">
                            <label class="dr-label">App Store Link :</label>
                            <input class="dr-input" required type="text" name="appstore"
                                placeholder="https://apps.apple.com/..." value="<?php echo $r('appstore'); ?>">
                        </div>
                        <div class="dr-col">
                            <label class="dr-label">Play Store Link :</label>
                            <input class="dr-input" required type="text" name="playstore"
                                placeholder="https://play.google.com/..." value="<?php echo $r('playstore'); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 40px;">
                <button type="submit" class="dr-btn">Save Changes</button>
            </div>
        </form>
    </section>
</div>

<!-- jQuery (skip if already loaded by your admin template) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<!-- Summernote JS -->
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<script>
    $(function () {
        $('#descriptionEditor').summernote({
            height: 200,
            placeholder: 'Enter Description'
        });
    });

    // --- Combined image gallery: existing (saved) images + newly selected files,
    // all rendered in the same row, each with its own × cancel button. ---

    var drNewFiles = []; // holds the File objects currently selected for upload
    var newImagesInput = document.getElementById('newImagesInput');
    var gallery = document.getElementById('imageGallery');
    var removeInputsHolder = document.getElementById('removeImagesInputs');

    // Rebuilds the <input type="file"> FileList from drNewFiles using DataTransfer,
    // since browsers don't let you edit input.files directly.
    function drSyncFileInput() {
        var dt = new DataTransfer();
        drNewFiles.forEach(function (file) { dt.items.add(file); });
        newImagesInput.files = dt.files;
    }

    function drRenderNewImage(file, index) {
        var reader = new FileReader();
        reader.onload = function (ev) {
            var item = document.createElement('div');
            item.className = 'dr-gallery-item';
            item.setAttribute('data-new-index', index);
            item.innerHTML =
                '<span class="dr-gallery-tag" style="background:rgba(41,68,156,0.85);">New</span>' +
                '<button type="button" class="dr-gallery-cancel" aria-label="Remove image">&times;</button>' +
                '<img src="' + ev.target.result + '" alt="New Image">';

            item.querySelector('.dr-gallery-cancel').addEventListener('click', function () {
                drRemoveNewImage(index);
            });

            gallery.appendChild(item);
        };
        reader.readAsDataURL(file);
    }

    newImagesInput.addEventListener('change', function (e) {
        // Append newly chosen files to whatever was already selected.
        Array.from(e.target.files).forEach(function (file) {
            var index = drNewFiles.length;
            drNewFiles.push(file);
            drRenderNewImage(file, index);
        });
        drSyncFileInput();
    });

    function drRemoveNewImage(index) {
        drNewFiles.splice(index, 1);
        drSyncFileInput();

        // Re-render new-image items so their indexes stay correct.
        gallery.querySelectorAll('.dr-gallery-item[data-new-index]').forEach(function (el) { el.remove(); });
        drNewFiles.forEach(function (file, i) { drRenderNewImage(file, i); });
    }

    // Existing (already-saved) images: clicking × removes it from the gallery
    // and adds a hidden checked checkbox so the server knows to delete it.
    function drRemoveExistingImage(btn) {
        var item = btn.closest('.dr-gallery-item');
        var path = item.getAttribute('data-existing');

        var hidden = document.createElement('input');
        hidden.type = 'checkbox';
        hidden.name = 'remove_images[]';
        hidden.value = path;
        hidden.checked = true;
        hidden.style.display = 'none';
        removeInputsHolder.appendChild(hidden);

        item.remove();
    }

    // --- Toaster ---
    function drShowToast(message) {
        var container = document.getElementById('drToastContainer');
        if (!container) return;

        var toast = document.createElement('div');
        toast.className = 'dr-toast';
        toast.innerHTML =
            '<i class="fa fa-check-circle"></i>' +
            '<span>' + message + '</span>' +
            '<button type="button" class="dr-toast-close" aria-label="Close">&times;</button>' +
            '<div class="dr-toast-progress"></div>';

        container.appendChild(toast);
        requestAnimationFrame(function () { toast.classList.add('dr-toast-show'); });

        var hideTimer = setTimeout(function () { drHideToast(toast); }, 3000);
        toast.querySelector('.dr-toast-close').addEventListener('click', function () {
            clearTimeout(hideTimer);
            drHideToast(toast);
        });
    }

    function drHideToast(toast) {
        toast.classList.remove('dr-toast-show');
        toast.classList.add('dr-toast-hide');
        setTimeout(function () {
            if (toast.parentNode) toast.parentNode.removeChild(toast);
        }, 350);
    }

    // --- Simple required-field validation (text inputs only; Summernote
    // and the multi-file input are validated server-side) ---
    function drGetErrorEl(field) {
        var next = field.nextElementSibling;
        if (next && next.classList && next.classList.contains('dr-error-msg')) return next;
        var msg = document.createElement('div');
        msg.className = 'dr-error-msg';
        msg.textContent = 'This field is required.';
        field.insertAdjacentElement('afterend', msg);
        return msg;
    }

    function drShowError(field) {
        field.classList.add('dr-invalid');
        var msg = drGetErrorEl(field);
        msg.classList.add('dr-show');
    }

    function drClearError(field) {
        field.classList.remove('dr-invalid');
        var next = field.nextElementSibling;
        if (next && next.classList && next.classList.contains('dr-error-msg')) {
            next.classList.remove('dr-show');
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

        var form = document.getElementById('appForm');
        if (!form) return;

        var requiredFields = form.querySelectorAll('input.dr-input[required]');

        requiredFields.forEach(function (field) {
            field.addEventListener('input', function () {
                if (field.value.trim() !== '') drClearError(field);
            });
        });

        form.addEventListener('submit', function (e) {
            var firstInvalid = null;

            requiredFields.forEach(function (field) {
                if (field.value.trim() === '') {
                    drShowError(field);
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