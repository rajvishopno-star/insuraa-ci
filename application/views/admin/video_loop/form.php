<?php
// application/views/admin/video_loop/form.php
// Expects: $record (array|null), $title
?>
<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>

<?php
$r = function ($key, $default = '') use ($record) {
    return isset($record[$key]) ? htmlspecialchars($record[$key]) : $default;
};

$is_active = isset($record['status']) ? (int) $record['status'] : 1;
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
        padding: 24px;
    }

    .dr-row {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
        margin-bottom: 18px;
    }

    .dr-col {
        flex: 1;
        min-width: 240px;
    }

    .dr-label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        font-size: 15px;
        color: #333;
    }

    .dr-label .req {
        color: #e3342f;
        margin-left: 3px;
    }

    .dr-hint {
        font-weight: 400;
        color: #718096;
        font-size: 12px;
        margin-top: 4px;
        display: block;
    }

    .dr-input,
    select.dr-input {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #cbd5e1;
        border-radius: 4px;
        font-size: 14px;
        transition: border-color 0.2s;
    }

    .dr-input:focus,
    select.dr-input:focus {
        border-color: #29449C;
        outline: none;
        box-shadow: 0 0 0 3px rgba(41, 68, 156, 0.15);
    }

    .dr-btn {
        background: #29449C;
        color: #fff;
        border: none;
        padding: 11px 32px;
        border-radius: 4px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        transition: background 0.15s ease;
    }

    .dr-btn:hover {
        background: #1e3375;
    }

    .dr-btn-cancel {
        background: #64748b;
        color: #fff;
        border: none;
        padding: 11px 26px;
        border-radius: 4px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none !important;
        display: inline-block;
        margin-left: 10px;
    }

    .dr-btn-cancel:hover {
        background: #475569;
        color: #fff;
    }

    .dr-input.dr-invalid {
        border-color: #e3342f !important;
        background: #fff5f5;
    }

    .dr-error-msg {
        color: #e3342f;
        font-size: 12px;
        margin-top: 4px;
        display: none;
    }

    .insta-preview-box {
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 6px;
        padding: 14px;
        margin-top: 8px;
        font-size: 13px;
        color: #475569;
    }
</style>

<div class="content-wrapper">
    <section class="content-header" style="position: relative; padding: 15px 15px 0 15px;">
        <h1><?php echo !empty($record['id']) ? 'Edit Video Reel' : 'Add New Video Reel'; ?></h1>
        <div style="position: absolute; right: 15px; top: 15px;">
            <a href="<?php echo base_url('admin/video-loop') ?>" class="btn btn-default" style="font-weight: 600;">
                <i class="fa fa-arrow-left"></i> Back to Reels List
            </a>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-10 col-md-offset-1 col-xs-12">

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible" style="border-radius: 4px;">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h4><i class="icon fa fa-ban"></i> Validation Error!</h4>
                        <?php echo $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <div class="dr-panel">
                    <div class="dr-panel-head">
                        <i class="fa fa-instagram"></i> <?php echo !empty($record['id']) ? 'Edit Instagram Reel Details' : 'Add New Instagram Reel'; ?>
                    </div>
                    <div class="dr-panel-body">
                        <form action="<?php echo base_url('admin/video-loop/save'); ?>" method="post" id="reelForm">
                            <input type="hidden" name="id" value="<?php echo $r('id'); ?>">

                            <!-- Instagram URL (Full width) -->
                            <div class="dr-row">
                                <div class="dr-col" style="flex: 1 1 100%;">
                                    <label class="dr-label">Instagram Reel URL <span class="req">*</span></label>
                                    <input type="url" name="instagram_url" id="instagram_url" class="dr-input"
                                        placeholder="https://www.instagram.com/p/DbTH-a9ypkU/ or https://www.instagram.com/reel/..."
                                        value="<?php echo $r('instagram_url'); ?>" required>
                                    <span class="dr-error-msg" id="err_instagram_url">Please enter a valid Instagram URL.</span>
                                    <span class="dr-hint">
                                        <i class="fa fa-info-circle"></i> Simply copy and paste the link of your Instagram Reel or Post here.
                                    </span>
                                </div>
                            </div>

                            <div class="dr-row">
                                <!-- Title / Label -->
                                <div class="dr-col">
                                    <label class="dr-label">Title / Note (For your reference)</label>
                                    <input type="text" name="title" id="title" class="dr-input"
                                        placeholder="e.g. Life Insurance Benefits Reel"
                                        value="<?php echo $r('title'); ?>">
                                    <span class="dr-hint">Optional label to identify this reel in admin.</span>
                                </div>

                                <!-- Sort Order -->
                                <div class="dr-col">
                                    <label class="dr-label">Sort Order</label>
                                    <input type="number" name="sort_order" id="sort_order" class="dr-input"
                                        placeholder="1, 2, 3..."
                                        value="<?php echo $r('sort_order', 1); ?>" min="0">
                                    <span class="dr-hint">Order in which the video reel appears on the homepage carousel.</span>
                                </div>

                                <!-- Status -->
                                <div class="dr-col">
                                    <label class="dr-label">Status</label>
                                    <select name="status" id="status" class="dr-input">
                                        <option value="1" <?php echo $is_active == 1 ? 'selected' : ''; ?>>Active (Visible on Website)</option>
                                        <option value="0" <?php echo $is_active == 0 ? 'selected' : ''; ?>>Inactive (Hidden)</option>
                                    </select>
                                    <span class="dr-hint">Set to inactive if you want to temporarily hide this reel.</span>
                                </div>
                            </div>

                            <hr style="margin: 25px 0 20px; border-color: #eee;">

                            <!-- Actions -->
                            <div style="text-align: right;">
                                <a href="<?php echo base_url('admin/video-loop'); ?>" class="dr-btn-cancel">Cancel</a>
                                <button type="submit" class="dr-btn">
                                    <i class="fa fa-check"></i> <?php echo !empty($record['id']) ? 'Update Reel' : 'Save Reel'; ?>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<!-- jQuery Form Validation -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('reelForm');
        var urlInput = document.getElementById('instagram_url');
        var errUrl = document.getElementById('err_instagram_url');

        form.addEventListener('submit', function (e) {
            var val = urlInput.value.trim();
            if (!val || (!val.startsWith('http://') && !val.startsWith('https://'))) {
                e.preventDefault();
                urlInput.classList.add('dr-invalid');
                errUrl.style.display = 'block';
                urlInput.focus();
            } else {
                urlInput.classList.remove('dr-invalid');
                errUrl.style.display = 'none';
            }
        });

        urlInput.addEventListener('input', function () {
            if (this.value.trim()) {
                this.classList.remove('dr-invalid');
                errUrl.style.display = 'none';
            }
        });
    });
</script>
