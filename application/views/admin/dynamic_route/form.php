<?php
// application/views/admin/dynamic_route/form.php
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

// Helper: renders a file input + a live preview <img> under/above it.
// Shows the existing DB image on load (if any), and swaps to the
// newly chosen file instantly via JS before the form is even submitted.
$file_field = function ($name, $recommended_size = '') use ($record) {
    $existing = !empty($record[$name]) ? base_url($record[$name]) : '';
    $preview_id = 'preview_' . $name;
    ob_start();
    ?>
<div class="dr-file-field">
    <?php if ($recommended_size): ?>
    <label class="dr-label">Image : <span class="dr-hint">(Recommended Size :
            <?php echo $recommended_size; ?>)
        </span></label>
    <?php endif; ?>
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
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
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

.tag-input-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 10px;
}

.tag-input-row .dr-input {
    flex: 1;
    margin: 0;
}

.tag-btn {
    width: 38px;
    height: 38px;
    flex-shrink: 0;
    border: none;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s;
}

.tag-btn-add {
    background: #13ce96;
    color: #fff;
}

.tag-btn-add:hover {
    background: #0fb583;
}

.tag-btn-remove {
    background: #f43f5e;
    color: #fff;
}

.tag-btn-remove:hover {
    background: #dc2743;
}
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1>
            <?php echo $record ? 'Edit Dynamic Page' : 'Add Dynamic Page'; ?>
        </h1>
    </section>

    <section class="content">
        <?php if ($this->session->flashdata('error')): ?>
        <div id="toast-error-msg" style="display:none;"><?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
        <div id="toast-success-msg" style="display:none;"><?php echo $this->session->flashdata('success'); ?></div>
        <?php endif; ?>

        <form id="drForm" action="<?php echo base_url('admin/dynamic-route/save'); ?>" method="post"
            enctype="multipart/form-data" novalidate>
            <input type="hidden" name="id" value="<?php echo $r('id'); ?>">
            

             <!-- Book a Demo Now -->
            <div class="dr-panel">
                <div class="dr-panel-head">Book a Demo Now</div>
                <div class="dr-panel-body">
                   <label class="dr-label">Page Type :</label>

<select name="page_type" class="form-control">
    <option value="">Select Page Type</option>

    <option value="1" <?php echo ($r('page_type') == 1) ? 'selected' : ''; ?>>
        Main Page
    </option>

    <option value="2" <?php echo ($r('page_type') == 2) ? 'selected' : ''; ?>>
        Other Page
    </option>
</select>
                    
                    <label class="dr-label">Title :</label>
                    <div style="display:flex; gap:8px; align-items:center;">
                        <input class="dr-input" required type="text" id="title1" name="title1" placeholder="Enter Title"
                            value="<?php echo $r('title1'); ?>" style="flex:1;">
                        <button type="button" id="btnGenerateAI" class="dr-btn" style="white-space:nowrap; padding:9px 18px;" onclick="drGenerateAISEO()">
                            <i class="fa fa-magic"></i> Generate with AI
                        </button>
                    </div>
                    <label class="dr-label">Sub Title <span class="dr-hint">(write in 10 words)</span> :</label>
                    <input class="dr-input" required type="text" id="sub_title1" name="sub_title1" placeholder="Enter Sub Title"
                        value="<?php echo $r('sub_title1'); ?>">
                    <br><br>
                    <label class="dr-label">Description <span class="dr-hint">(write in 30 words)</span> :</label>
                    <textarea class="dr-textarea" required name="description1" id="description1"
                        placeholder="Enter Description"><?php echo $r('description1'); ?></textarea>
                    <!-- <br><br> -->
                    <!-- <label class="dr-label">Button Text :</label>
                    <input class="dr-input" type="text" name="btn1" placeholder="Schedule Demo"
                        value="<?php echo $r('btn1'); ?>"> -->
                </div>
            </div>
             <div class="dr-panel">
                <div class="dr-panel-head">Route Detail</div>
                <div class="dr-panel-body">
                    <label class="dr-label">Route Name <span class="dr-hint">(example : demo-billing-software)</span>
                        :</label>
                   <input class="dr-input" required type="text" name="route_name" id="route_name" placeholder="Enter Route Name"
    value="<?php echo $r('route_name'); ?>" required
    oninput="this.value = this.value.replace(/\s+/g, '-');">
                </div>
            </div>

            <!-- Meta Data -->
            <div class="dr-panel">
                <div class="dr-panel-head">Meta Data</div>
                <div class="dr-panel-body">
                    <div class="dr-row">
                      <div class="dr-col"><label class="dr-label">Meta Title :</label>
                            <input class="dr-input" required type="text" name="meta_title" id="meta_title"
                                placeholder="Enter Meta Title" value="<?php echo $r('meta_title'); ?>">
                        </div>
                        <div class="dr-col"><label class="dr-label">Meta Description :</label>
                            <input class="dr-input" required type="text" name="meta_description" id="meta_description"
                                placeholder="Enter Meta Description" value="<?php echo $r('meta_description'); ?>">
                        </div>
                        <div class="dr-col"><label class="dr-label">Meta Keywords :</label>
                            <textarea class="dr-textarea" required name="meta_keywords" id="meta_keywords"
                                placeholder="Enter Meta Keywords"><?php echo $r('meta_keywords'); ?></textarea>
                        </div>
                      </div>
                    <div class="dr-row">
                        <div class="dr-col"><label class="dr-label">OG Title :</label>
                            <input class="dr-input" required type="text" name="og_title" id="og_title" placeholder="Enter OG Title"
                                value="<?php echo $r('og_title'); ?>">
                        </div>
                        <div class="dr-col"><label class="dr-label">OG Description :</label>
                            <textarea class="dr-textarea" required name="og_description" id="og_description"
                                placeholder="Enter OG Description"><?php echo $r('og_description'); ?></textarea>
                        </div>
                    </div>
                    <div class="dr-row">
                        <div class="dr-col"><label class="dr-label">Twitter Title :</label>
                          <input class="dr-input" required type="text" name="twitter_title" id="twitter_title"
                                 placeholder="Enter Twitter Title" value="<?php echo $r('twitter_title'); ?>">
                      </div>
                      <div class="dr-col"><label class="dr-label">Twitter Description :</label>
                        <textarea class="dr-textarea" required name="twitter_description" id="twitter_description"
                                  placeholder="Enter Twitter Description"><?php echo $r('twitter_description'); ?></textarea>
                      </div>
                    </div>
                </div>
            </div>

            <!-- Schema code -->
            <div class="dr-panel">
                <div class="dr-panel-head">Schema code / Header Script</div>
                <div class="dr-panel-body">
                    <label class="dr-label">Header Script :</label>
                   <textarea class="dr-textarea" style="min-height:160px" name="header_script" id="header_script"
    placeholder="Enter Header Script / Schema Code"><?php echo $r('header_script'); ?></textarea>
                </div>
            </div>           

            <div class="dr-panel">
                <div class="dr-panel-head">Popular Tags</div>
                <div class="dr-panel-body">
                    <label class="dr-label">Popular Tags <span class="dr-hint">(example : demo-billing-software)</span>
                        :</label>

                    <div id="tagsWrapper">
                        <?php
            // Agar edit form ma existing tags hoy (comma separated ke array), tene split kari lo
            $existing_tags = [];
            $tags_val = $r('tags');
            if (!empty($tags_val)) {
                $existing_tags = is_array($tags_val) ? $tags_val : explode(',', $tags_val);
            }
            if (empty($existing_tags)) {
                $existing_tags = ['']; // at least 1 empty row
            }
            ?>

                        <?php foreach ($existing_tags as $i => $tag_val): ?>
                        <div class="tag-input-row">
                            <input class="dr-input" type="text" name="tags[]" placeholder="Enter Tag Name"
                                value="<?php echo htmlspecialchars(trim($tag_val)); ?>">

                            <!-- <button type="button" class="tag-btn tag-btn-add" onclick="addTagRow(this)">
                                <i class="fa fa-plus"></i>
                            </button> -->
                            <button type="button" class="tag-btn tag-btn-remove" onclick="removeTagRow(this)"
                                <?php echo count($existing_tags) <= 1 ? 'style="display:none;"' : ''; ?>>
                                <i class="fa fa-minus"></i>
                            </button>
                        </div>
                        <?php endforeach; ?>
                    </div>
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
    reader.onload = function(e) {
        img.src = e.target.result;
        if (box) box.style.display = 'inline-block';
    };
    reader.readAsDataURL(input.files[0]);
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

// Tracks any pending auto-hide timers per error element so repeated
// errors on the same field don't stack multiple timers.
var drAutoHideTimers = new WeakMap();

function drShowError(field, text, autoHide) {
    field.classList.add('dr-invalid');
    var msg = drGetErrorEl(field);
    if (text) msg.textContent = text;
    msg.classList.remove('dr-fade-out');
    msg.classList.add('dr-show');

    // Cancel any previous auto-hide timer for this message.
    var existingTimer = drAutoHideTimers.get(msg);
    if (existingTimer) {
        clearTimeout(existingTimer);
        drAutoHideTimers.delete(msg);
    }

    // Image (file) field errors that are NOT the plain "required"
    // message auto-dismiss after 3 seconds instead of staying until
    // the user fixes the field.
    if (autoHide) {
        var timer = setTimeout(function() {
            msg.classList.add('dr-fade-out');
            setTimeout(function() {
                msg.classList.remove('dr-show', 'dr-fade-out');
                field.classList.remove('dr-invalid');
            }, 400); // matches the CSS opacity transition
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

document.addEventListener('DOMContentLoaded', function() {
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

    var form = document.getElementById('drForm');
    if (!form) return;

    var requiredFields = form.querySelectorAll('[required]');

    // Clear the red error as soon as the user fixes the field.
    requiredFields.forEach(function(field) {
        var evt = (field.tagName === 'SELECT' || field.type === 'file') ? 'change' : 'input';
        field.addEventListener(evt, function() {
            if (field.type === 'file') {
                if (field.files && field.files.length > 0) drClearError(field);
            } else if (field.value.trim() !== '') {
                drClearError(field);
            }
        });
    });

    form.addEventListener('submit', function(e) {
        var firstInvalid = null;

        requiredFields.forEach(function(field) {
            var isEmpty = (field.type === 'file') ?
                !(field.files && field.files.length > 0) :
                field.value.trim() === '';

            if (isEmpty) {
                // Image/file field errors auto-hide after 3 seconds;
                // all other "required" field errors stay until fixed.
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
            firstInvalid.scrollIntoView({
                behavior: 'smooth',
                block: 'center'
            });
            firstInvalid.focus({
                preventScroll: true
            });
        }
    });
});

</script>
<script>
function drSetLoading(isLoading) {
    var btn = document.getElementById('btnGenerateAI');
    if (!btn) return;
    if (isLoading) {
        btn.disabled = true;
        btn.dataset.originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Generating...';
    } else {
        btn.disabled = false;
        if (btn.dataset.originalText) btn.innerHTML = btn.dataset.originalText;
    }
}

// Rebuilds the Popular Tags rows from a comma-separated tags string.
function drFillTagRows(tagsCsv) {
    var wrapper = document.getElementById('tagsWrapper');
    if (!wrapper) return;

    var tags = (tagsCsv || '')
        .split(',')
        .map(function(t) { return t.trim(); })
        .filter(function(t) { return t.length > 0; });

    if (tags.length === 0) tags = [''];

    wrapper.innerHTML = '';

    tags.forEach(function(tagVal) {
        var row = document.createElement('div');
        row.className = 'tag-input-row';

        var input = document.createElement('input');
        input.className = 'dr-input';
        input.type = 'text';
        input.name = 'tags[]';
        input.placeholder = 'Enter Tag Name';
        input.value = tagVal;

        var removeBtn = document.createElement('button');
        removeBtn.type = 'button';
        removeBtn.className = 'tag-btn tag-btn-remove';
        removeBtn.innerHTML = '<i class="fa fa-minus"></i>';
        removeBtn.setAttribute('onclick', 'removeTagRow(this)');
        if (tags.length <= 1) removeBtn.style.display = 'none';

        row.appendChild(input);
        row.appendChild(removeBtn);
        wrapper.appendChild(row);
    });
}

function drFillField(id, value) {
    var el = document.getElementById(id);
    if (!el) return;
    el.value = value || '';
    // Clear any "required" error styling since the field now has a value.
    if (typeof drClearError === 'function') drClearError(el);
}

function drGenerateAISEO() {
    var titleField = document.getElementById('title1');
    var title1 = titleField ? titleField.value.trim() : '';

    if (!title1) {
        if (typeof drShowError === 'function') {
            drShowError(titleField, 'Please enter Title first.', true);
        } else {
            alert('Please enter Title first.');
        }
        titleField.focus();
        return;
    }

    drSetLoading(true);

    var formData = new URLSearchParams();
    formData.append('title1', title1);

    fetch('<?php echo base_url('admin/Dynamic_route/generate_seo'); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: formData.toString()
        })
        .then(function(res) {
            return res.json();
        })
        .then(function(res) {
            drSetLoading(false);

            if (!res || res.status !== true || !res.data) {
                toastr.error((res && res.message) ? res.message : 'Failed to generate SEO data.');
                return;
            }

            var d = res.data;

            drFillField('route_name', d.route_name);
            drFillField('meta_title', d.meta_title);  
           drFillField('description1', d.description1);
            drFillField('sub_title1', d.sub_title1);
            drFillField('meta_description', d.meta_description);
            drFillField('meta_keywords', d.meta_keywords);
            drFillField('og_title', d.og_title);
            drFillField('og_description', d.og_description);
            drFillField('twitter_title', d.twitter_title);
            drFillField('twitter_description', d.twitter_description);
            drFillField('header_script', d.schema_code);

            drFillTagRows(d.tags);

            toastr.success('SEO data generated successfully!');
        })
        .catch(function(err) {
            drSetLoading(false);
            console.error(err);
            toastr.error('Something went wrong while generating SEO data.');
        });
}
</script>