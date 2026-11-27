<!-- Toastr CSS (add once in your admin layout/header if not already included) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">

<style>
  /* ===== Create Blog Form - improved look ===== */
  .content-header h1 {
    font-family: inherit;
    font-weight: 600;
  }

  .box {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
  }

  .box-header .box-title {
    font-size: 16px;
    font-weight: 600;
  }

  .blog-form label {
    font-weight: 600;
    font-size: 13.5px;
    color: #2b2f38;
    margin-bottom: 6px;
  }

  .blog-form .form-group {
    margin-bottom: 22px;
  }

  .blog-form .form-control {
    font-family: inherit;
    font-size: 14px;
    color: #2b2f38;
    border: 1px solid #dfe3e8;
    border-radius: 6px;
    padding: 10px 14px;
    height: auto;
    box-shadow: none;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }

  .blog-form .form-control::placeholder {
    color: #a3a9b3;
    font-size: 13.5px;
  }

  .blog-form .form-control:focus {
    border-color: #5a67e0;
    box-shadow: 0 0 0 3px rgba(90, 103, 224, 0.12);
  }

  .blog-form textarea.form-control {
    resize: vertical;
    line-height: 1.6;
  }

  .blog-form .help-block {
    color: #8a8f98;
    font-size: 12.5px !important;
    margin-top: 6px;
  }

  .blog-form .help-block code {
    background: #f2f4f6;
    color: #c0398a;
    padding: 1px 6px;
    border-radius: 4px;
    font-size: 12px;
  }

  /* Custom file input */
  .file-upload-wrap {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
  }

  .file-upload-btn {
    position: relative;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #f2f4f6;
    border: 1px solid #dfe3e8;
    color: #2b2f38;
    font-size: 13.5px;
    font-weight: 600;
    padding: 9px 18px;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.15s ease;
  }

  .file-upload-btn:hover {
    background: #e8eaed;
  }

  .file-upload-btn input[type="file"] {
    position: absolute;
    inset: 0;
    opacity: 0;
    cursor: pointer;
  }

  .file-upload-name {
    font-size: 13.5px;
    color: #666;
  }

  .box-footer {
    background: #fafbfc;
    border-top: 1px solid #eee;
    padding: 18px 20px;
  }

  .blog-form .btn-primary {
    background: #5a67e0;
    border-color: #5a67e0;
    font-weight: 600;
    padding: 9px 22px;
    border-radius: 6px;
  }

  .blog-form .btn-primary:hover {
    background: #4854d4;
    border-color: #4854d4;
  }

  .blog-form .btn-default {
    border-radius: 6px;
    font-weight: 600;
    padding: 9px 20px;
    border: 1px solid #dfe3e8;
    color: #444;
  }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Create Blog Post
      <small></small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo base_url('admin/blog') ?>"><i class="fa fa-dashboard"></i> Blog List</a></li>
      <li class="active">Create</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-md-12 col-xs-12">

        <!-- Flash / validation errors are shown as toasts instead of static alert boxes.
             $form_errors and $old_input are passed from the controller (set once, via flashdata,
             right after a redirect) so they only ever appear for the request that follows a submit,
             never again on a plain page refresh. -->
        <?php if (!empty($this->session->flashdata('error'))): ?>
          <div id="toast-error-msg" style="display:none;"><?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>

        <?php if (!empty($form_errors)): ?>
          <div id="toast-validation-msg" style="display:none;"><?php echo strip_tags($form_errors); ?></div>
        <?php endif; ?>

        <div class="box">
          <div class="box-header">
            <h3 class="box-title">Add Blog</h3>
          </div>
          <!-- /.box-header -->
          <form role="form" class="blog-form" action="<?php echo base_url('admin/blog/create') ?>" method="post"
            enctype="multipart/form-data">
            <div class="box-body">

              <div class="form-group">
                <label for="title">Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title" placeholder="Enter blog title"
                  value="<?php echo isset($old_input['title']) ? htmlspecialchars($old_input['title']) : ''; ?>"
                  required autocomplete="off">
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="category">Category <span class="text-danger">*</span></label>
                    <select class="form-control" id="category" name="category" required>
                      <?php $selected_category = isset($old_input['category']) ? $old_input['category'] : ''; ?>
                      <option value="">Select Category</option>
                      <option value="Insurance Guide" <?php echo ($selected_category == 'Insurance Guide') ? 'selected' : ''; ?>>Insurance
                        Guide</option>
                      <option value="CRM Tips" <?php echo ($selected_category == 'CRM Tips') ? 'selected' : ''; ?>>CRM
                        Tips</option>
                      <option value="Investment" <?php echo ($selected_category == 'Investment') ? 'selected' : ''; ?>>
                        Investment</option>
                      <option value="Loan Management" <?php echo ($selected_category == 'Loan Management') ? 'selected' : ''; ?>>Loan
                        Management</option>
                      <option value="Product Update" <?php echo ($selected_category == 'Product Update') ? 'selected' : ''; ?>>Product
                        Update</option>
                      <option value="Business Growth" <?php echo ($selected_category == 'Business Growth') ? 'selected' : ''; ?>>Business
                        Growth</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" class="form-control" id="author" name="author"
                      placeholder="Default: Insuraa Team"
                      value="<?php echo isset($old_input['author']) ? htmlspecialchars($old_input['author']) : 'Insuraa Team'; ?>"
                      autocomplete="off">
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label for="image">Featured Image</label>
                <div class="file-upload-wrap">
                  <label class="file-upload-btn">
                    <i class="fa fa-upload"></i> Choose File
                    <input type="file" id="image" name="image">
                  </label>
                  <span class="file-upload-name" id="file-upload-name">No file chosen</span>
                </div>
                <p class="help-block">Formats supported: JPG, JPEG, PNG, GIF. Max size 2MB.</p>
              </div>

              <div class="form-group">
                <label for="excerpt">Excerpt / Summary <span class="text-danger">*</span></label>
                <textarea class="form-control" id="excerpt" name="excerpt" rows="3"
                  placeholder="Enter a brief summary (will be shown in blog list)"
                  required><?php echo isset($old_input['excerpt']) ? htmlspecialchars($old_input['excerpt']) : ''; ?></textarea>
              </div>

              <div class="form-group">
                <label for="content">Full Content <span class="text-danger">*</span></label>
                <textarea class="form-control" id="content" name="content" rows="10"
                  placeholder="Enter full blog content (supports HTML tags)"
                  required><?php echo isset($old_input['content']) ? htmlspecialchars($old_input['content']) : ''; ?></textarea>
                <p class="help-block"><i class="fa fa-info-circle"></i> You can use HTML tags
                  (e.g., <code>&lt;p&gt;</code>, <code>&lt;h2&gt;</code>, <code>&lt;ul&gt;</code>,
                  <code>&lt;blockquote&gt;</code>) to style the blog content.
                </p>
              </div>

            </div>
            <!-- /.box-body -->

            <div class="box-footer">
              <button type="submit" class="btn btn-lg" style="background-color: #29449C;color: white;"><i class="fa fa-save"></i> Save Blog</button>
              <a href="<?php echo base_url('admin/blog') ?>" class="btn btn-lg" style="background-color: red;color: white;">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
<!-- /.content-wrapper -->

<!-- Toastr JS (add once in your admin layout/footer if not already included) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
<!-- CKEditor CDN -->
<script src="https://cdn.ckeditor.com/4.16.2/standard/ckeditor.js"></script>
<script>
  $(function () {
    // Initialize CKEditor
    CKEDITOR.replace('content', {
      height: 350,
      removePlugins: 'about',
      versionCheck: false
    });

    toastr.options = {
      closeButton: true,
      progressBar: true,
      positionClass: "toast-top-right",
      timeOut: 4000
    };

    var errorMsg = $('#toast-error-msg').length ? $('#toast-error-msg').text().trim() : '';
    var validationMsg = $('#toast-validation-msg').length ? $('#toast-validation-msg').text().trim() : '';

    if (errorMsg) {
      toastr.error(errorMsg);
    }
    if (validationMsg) {
      toastr.error(validationMsg);
    }

    // Show chosen file name next to the custom "Choose File" button
    $('#image').on('change', function () {
      var fileName = this.files.length ? this.files[0].name : 'No file chosen';
      $('#file-upload-name').text(fileName);
    });
  });
</script>