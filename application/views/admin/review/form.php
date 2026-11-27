<?php
// application/views/admin/review/form.php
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

$current_rating = isset($record['rating']) ? (int) $record['rating'] : 5;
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
    .dr-textarea,
    select.dr-input {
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

    /* --- validation errors --- */
    .dr-input.dr-invalid,
    .dr-textarea.dr-invalid,
    select.dr-invalid {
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
</style>

<div class="content-wrapper">
    <section class="content-header">
        <h1><?php echo $record ? 'Edit Review' : 'Add Review'; ?></h1>
    </section>

    <section class="content">
        <?php if ($this->session->flashdata('error')): ?>
            <div id="toast-error-msg" style="display:none;"><?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
            <div id="toast-success-msg" style="display:none;"><?php echo $this->session->flashdata('success'); ?></div>
        <?php endif; ?>

        <form id="reviewForm" action="<?php echo base_url('admin/review/save'); ?>" method="post" novalidate>
            <input type="hidden" name="id" value="<?php echo $r('id'); ?>">

            <div class="dr-panel">
                <div class="dr-panel-head">Review Details</div>
                <div class="dr-panel-body">

                    <div class="dr-row">
                        <div class="dr-col">
                            <label class="dr-label">Name :</label>
                            <input class="dr-input" required type="text" name="name" placeholder="Enter Customer Name"
                                value="<?php echo $r('name'); ?>">
                        </div>
                        <div class="dr-col">
                            <label class="dr-label">City :</label>
                            <input class="dr-input" required type="text" name="city" placeholder="Enter City"
                                value="<?php echo $r('city'); ?>">
                        </div>
                    </div>

                    <div class="dr-row">
                        <div class="dr-col">
                            <label class="dr-label">Rating :</label>
                            <select class="dr-input" required name="rating">
                                <?php for ($i = 5; $i >= 1; $i--): ?>
                                    <option value="<?php echo $i; ?>" <?php echo ($current_rating === $i) ? 'selected' : ''; ?>>
                                        <?php echo $i; ?> Star<?php echo $i > 1 ? 's' : ''; ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="dr-col">
                            <label class="dr-label">Date :</label>
                            <input class="dr-input" required type="date" name="review_date"
                                value="<?php echo $r('review_date'); ?>">
                        </div>
                    </div>

                    <label class="dr-label">Review :</label>
                    <textarea class="dr-textarea" required name="review"
                        placeholder="Enter Customer Review"><?php echo $r('review'); ?></textarea>
                </div>
            </div>

            <div style="margin-bottom: 40px;">
                <button type="submit" class="dr-btn">Save Changes</button>
            </div>
        </form>
    </section>
</div>

<script>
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

    function drShowError(field, text) {
        field.classList.add('dr-invalid');
        var msg = drGetErrorEl(field);
        if (text) msg.textContent = text;
        msg.classList.remove('dr-fade-out');
        msg.classList.add('dr-show');
    }

    function drClearError(field) {
        field.classList.remove('dr-invalid');
        var next = field.nextElementSibling;
        if (next && next.classList && next.classList.contains('dr-error-msg')) {
            next.classList.remove('dr-show', 'dr-fade-out');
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

        var form = document.getElementById('reviewForm');
        if (!form) return;

        var requiredFields = form.querySelectorAll('[required]');

        requiredFields.forEach(function (field) {
            var evt = (field.tagName === 'SELECT') ? 'change' : 'input';
            field.addEventListener(evt, function () {
                if (field.value.trim() !== '') {
                    drClearError(field);
                }
            });
        });

        form.addEventListener('submit', function (e) {
            var firstInvalid = null;

            requiredFields.forEach(function (field) {
                var isEmpty = field.value.trim() === '';

                if (isEmpty) {
                    drShowError(field, 'This field is required.');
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