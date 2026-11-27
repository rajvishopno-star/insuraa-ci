<!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"> -->

<?php
// application/views/admin/setting/form.php
// Main-content only view (sidebar/topbar come from admin_template wrapper).
// Expects: $record (array|null), $title

$r = function ($key) use ($record) {
    return isset($record[$key]) ? htmlspecialchars($record[$key]) : '';
};

// Helper: renders a file input + a live preview <img>, same pattern as
// the dynamic-route module. Shows the existing DB image on load (if any)
// and swaps to the newly chosen file instantly via JS.
$file_field = function ($name, $label, $recommended_size = '') use ($record) {
    $existing = !empty($record[$name]) ? base_url($record[$name]) : '';
    $preview_id = 'preview_' . $name;
    ob_start();
    ?>
    <div class="dr-file-field">
        <label class="dr-label">
            <?php echo $label; ?> :
            <?php if ($recommended_size): ?><span class="dr-hint">(Recommended Size :
                    <?php echo $recommended_size; ?>)
                </span>
            <?php endif; ?>
        </label>
        <div class="dr-preview-box" id="box_<?php echo $preview_id; ?>"
            style="<?php echo $existing ? '' : 'display:none'; ?>">
            <img id="<?php echo $preview_id; ?>" class="preview" src="<?php echo $existing; ?>">
        </div>
        <input type="file" name="<?php echo $name; ?>" accept="image/*"
            onchange="drPreviewImage(this, '<?php echo $preview_id; ?>')" <?php echo $existing ? '' : 'required'; ?>>
    </div>
    <?php
    return ob_get_clean();
};

// Decode existing JSON arrays (mobile / email) into plain PHP arrays.
// Always keep at least one (empty) row so the repeater has something to show.
$mobiles = [];
if (!empty($record['mobile'])) {
    $decoded = json_decode($record['mobile'], true);
    if (is_array($decoded))
        $mobiles = $decoded;
}
if (empty($mobiles))
    $mobiles = [''];

$emails = [];
if (!empty($record['email'])) {
    $decoded = json_decode($record['email'], true);
    if (is_array($decoded))
        $emails = $decoded;
}
if (empty($emails))
    $emails = [''];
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
        min-height: 70px;
    }

    .dr-card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 18px;
        margin-bottom: 15px;
    }

    .dr-card {
        border: 1px solid #eee;
        border-radius: 4px;
        padding: 14px;
        text-align: center;
        background: #fafafa;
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

    .dr-card img.preview,
    .dr-preview-box img.preview {
        width: 90px;
        height: 90px;
        object-fit: contain;
        display: block;
        margin: 0 auto;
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

    /* --- validation errors --- */
    .dr-input.dr-invalid,
    .dr-textarea.dr-invalid,
    select.dr-invalid {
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

    /* --- repeater rows (mobile / email +/-) --- */
    .dr-repeater-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .dr-repeater-row .dr-input {
        flex: 1;
    }

    .dr-repeater-btn {
        flex-shrink: 0;
        width: 36px;
        height: 36px;
        /* border-radius: 50%; */
        border: none;
        font-size: 18px;
        font-weight: 700;
        line-height: 1;
        cursor: pointer;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dr-repeater-add {
        background: #29449C;
    }

    .dr-repeater-add:hover {
        background: #1f3578;
    }

    .dr-repeater-remove {
        background: #e3342f;
    }

    .dr-repeater-remove:hover {
        background: #c42a23;
    }

    .dr-repeater-remove:disabled {
        background: #f1a9a6;
        cursor: not-allowed;
    }

    .dr-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .dr-label {
        margin: 0;
    }

    .dr-repeater-add {
        width: 36px;
        height: 36px;
        /* border-radius: 50%; */
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 20px;
        cursor: pointer;
    }

    .dr-label-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 10px;
    }

    .dr-repeater-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .dr-input {
        flex: 1;
    }
</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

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
        <h1>Site Settings</h1>
    </section>

    <section class="content">
        <!-- <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-ban"></i> Error!</h4>
                <?php echo $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-check"></i> Success!</h4>
                <?php echo $this->session->flashdata('success'); ?>
            </div>
        <?php endif; ?> -->

        <form id="settingForm" action="<?php echo base_url('admin/setting/save'); ?>" method="post"
            enctype="multipart/form-data" novalidate>
            <input type="hidden" name="id" value="<?php echo $r('id'); ?>">

            <!-- Branding: Logos & Favicon -->
            <div class="dr-panel">
                <div class="dr-panel-head">Branding</div>
                <div class="dr-panel-body">
                    <div class="dr-card-grid">
                        <div class="dr-card">
                            <?php echo $file_field('header_logo', 'Header Logo', '200 * 60'); ?>
                        </div>
                        <div class="dr-card">
                            <?php echo $file_field('footer_logo', 'Footer Logo', '200 * 60'); ?>
                        </div>
                        <div class="dr-card">
                            <?php echo $file_field('favicon', 'Favicon', '32 * 32'); ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Links -->
            <div class="dr-panel">
                <div class="dr-panel-head">Social Links</div>
                <div class="dr-panel-body">
                    <div class="dr-row">
                        <div class="dr-col">
                            <label class="dr-label">Facebook Link :</label>
                            <input class="dr-input" type="text" name="facebook" placeholder="https://facebook.com/..."
                                value="<?php echo $r('facebook'); ?>">
                        </div>
                        <div class="dr-col">
                            <label class="dr-label">Youtube Link :</label>
                            <input class="dr-input" type="text" name="youtube" placeholder="https://youtube.com/..."
                                value="<?php echo $r('youtube'); ?>">
                        </div>
                        <div class="dr-col">
                            <label class="dr-label">Instagram Link :</label>
                            <input class="dr-input" type="text" name="instagram" placeholder="https://instagram.com/..."
                                value="<?php echo $r('instagram'); ?>">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Details -->
            <div class="dr-panel">
                <div class="dr-panel-head">Contact Details</div>
                <div class="dr-panel-body">
                    <label class="dr-label">Address :</label>
                    <textarea class="dr-textarea" required name="address"
                        placeholder="Enter Full Address"><?php echo $r('address'); ?></textarea>
                    <br><br>

                    <div class="dr-row">
                        <div class="dr-col">
                            <label class="dr-label">Book Demo Number :</label>
                            <input class="dr-input" required type="text" name="bookdemonumber"
                                placeholder="Enter Book Demo Number" value="<?php echo $r('bookdemonumber'); ?>">
                        </div>
                        <div class="dr-col">
                            <label class="dr-label">WhatsApp Number :</label>
                            <input class="dr-input" required type="text" name="whatsapp"
                                placeholder="Enter WhatsApp Number" value="<?php echo $r('whatsapp'); ?>">
                        </div>
                    </div>
                    <br>

                    <!-- Mobile numbers repeater (+ / -) -->
                    <div class="row">

                        <!-- Mobile -->
                        <div class="col-md-6">
                            <div class="dr-label-row">
                                <label class="dr-label">Mobile Numbers :</label>

                                <button type="button" class="dr-repeater-btn dr-repeater-add"
                                    onclick="drAddRepeaterRow('mobileRepeater', 'mobile[]', 'Enter Mobile Number')">
                                    +
                                </button>
                            </div>

                            <div id="mobileRepeater">
                                <?php foreach ($mobiles as $i => $mobile): ?>
                                    <div class="dr-repeater-row">
                                        <input class="dr-input" type="text" name="mobile[]"
                                            placeholder="Enter Mobile Number" value="<?= htmlspecialchars($mobile); ?>">

                                        <button type="button" class="dr-repeater-btn dr-repeater-remove"
                                            onclick="drRemoveRepeaterRow(this)" <?= (count($mobiles) <= 1) ? 'disabled' : ''; ?>>
                                            &minus;
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <div class="dr-label-row">
                                <label class="dr-label">Email :</label>

                                <button type="button" class="dr-repeater-btn dr-repeater-add"
                                    onclick="drAddRepeaterRow('emailRepeater', 'email[]', 'Enter Email')">
                                    +
                                </button>
                            </div>

                            <div id="emailRepeater">
                                <?php foreach ($emails as $i => $email): ?>
                                    <div class="dr-repeater-row">
                                        <input class="dr-input" type="email" name="email[]" placeholder="Enter Email"
                                            value="<?= htmlspecialchars($email); ?>">

                                        <button type="button" class="dr-repeater-btn dr-repeater-remove"
                                            onclick="drRemoveRepeaterRow(this)" <?= (count($emails) <= 1) ? 'disabled' : ''; ?>>
                                            &minus;
                                        </button>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            <!-- Google Map -->
            <div class="dr-panel">
                <div class="dr-panel-head">Google Map</div>
                <div class="dr-panel-body">
                    <label class="dr-label">Map Iframe Embed Code : <span class="dr-hint">(paste the full
                            &lt;iframe&gt;...&lt;/iframe&gt; embed code)</span></label>
                    <textarea class="dr-textarea" style="min-height:120px" name="maplink"
                        placeholder="<iframe src=&quot;https://www.google.com/maps/embed?...&quot; ...></iframe>"><?php echo $r('maplink'); ?></textarea>
                </div>
            </div>

            <div style="margin-bottom: 40px;">
                <button type="submit" class="dr-btn">Save Changes</button>
            </div>
        </form>
    </section>
</div>

<script>
    // Live-previews the chosen file before upload, by reading it into a
    // data URL with FileReader and swapping the matching <img id="previewId">.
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

    // --- Repeater rows: mobile numbers & emails (+ / -) ---

    function drAddRepeaterRow(containerId, inputName, placeholder) {
        var container = document.getElementById(containerId);

        // Remove the "+" button from the current last row (only the newest
        // row should show "+"), and enable all "-" buttons since there
        // will be more than one row after adding.
        var addBtns = container.querySelectorAll('.dr-repeater-add');
        addBtns.forEach(function (btn) { btn.remove(); });

        var row = document.createElement('div');
        row.className = 'dr-repeater-row';

        var isEmail = inputName.indexOf('email') !== -1;
        row.innerHTML =
            '<input class="dr-input" type="' + (isEmail ? 'email' : 'text') + '" name="' + inputName + '" placeholder="' + placeholder + '">' +
            '<button type="button" class="dr-repeater-btn dr-repeater-remove" onclick="drRemoveRepeaterRow(this)">&minus;</button>' +
            '<button type="button" class="dr-repeater-btn dr-repeater-add" onclick="drAddRepeaterRow(\'' + containerId + '\', \'' + inputName + '\', \'' + placeholder + '\')">+</button>';

        container.appendChild(row);
        drUpdateRemoveButtons(container);
        row.querySelector('input').focus();
    }

    function drRemoveRepeaterRow(btn) {
        var row = btn.closest('.dr-repeater-row');
        var container = row.parentElement;
        var rows = container.querySelectorAll('.dr-repeater-row');

        if (rows.length <= 1) return; // always keep at least one row

        var hadAddBtn = row.querySelector('.dr-repeater-add') !== null;
        row.remove();

        // If we removed the row that had the "+" button, move it to the new last row.
        if (hadAddBtn) {
            var remainingRows = container.querySelectorAll('.dr-repeater-row');
            var lastRow = remainingRows[remainingRows.length - 1];
            if (lastRow && !lastRow.querySelector('.dr-repeater-add')) {
                var inputName = lastRow.querySelector('input').name;
                var placeholder = lastRow.querySelector('input').placeholder;
                var addBtn = document.createElement('button');
                addBtn.type = 'button';
                addBtn.className = 'dr-repeater-btn dr-repeater-add';
                addBtn.textContent = '+';
                addBtn.setAttribute('onclick', "drAddRepeaterRow('" + container.id + "', '" + inputName + "', '" + placeholder + "')");
                lastRow.appendChild(addBtn);
            }
        }

        drUpdateRemoveButtons(container);
    }

    // Disables the "-" button when only one row is left, so the last row can't be removed.
    function drUpdateRemoveButtons(container) {
        var rows = container.querySelectorAll('.dr-repeater-row');
        rows.forEach(function (row) {
            var removeBtn = row.querySelector('.dr-repeater-remove');
            if (removeBtn) removeBtn.disabled = (rows.length <= 1);
        });
    }

    // Returns (creating if needed) the red error <div> that sits right
    // after a given field.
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
        // Auto-hide the top flashdata alert box (Error!/Success!) after 3 seconds.
        document.querySelectorAll('.alert-dismissible').forEach(function (alertBox) {
            setTimeout(function () {
                alertBox.style.transition = 'opacity 0.4s ease';
                alertBox.style.opacity = '0';
                setTimeout(function () {
                    alertBox.style.display = 'none';
                }, 400);
            }, 3000);
        });

        var form = document.getElementById('settingForm');
        if (!form) return;

        var requiredFields = form.querySelectorAll('[required]');

        requiredFields.forEach(function (field) {
            var evt = (field.tagName === 'SELECT' || field.type === 'file') ? 'change' : 'input';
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