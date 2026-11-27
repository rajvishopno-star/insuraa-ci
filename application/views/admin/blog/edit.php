<!-- Toastr CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Edit
      <small>Blog Post</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="<?php echo base_url('admin/blog') ?>"><i class="fa fa-dashboard"></i> Blog List</a></li>
      <li class="active">Edit</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-md-12 col-xs-12">

        <?php if ($this->session->flashdata('error')): ?>
          <div id="toast-error-msg" style="display:none;"><?php echo $this->session->flashdata('error'); ?></div>
        <?php endif; ?>

        <div class="box">
          <div class="box-header">
            <h3 class="box-title">Edit Blog</h3>
          </div>
          <!-- /.box-header -->
          <form role="form" action="<?php echo base_url('admin/blog/edit/' . $blog['id']) ?>" method="post"
            enctype="multipart/form-data">
            <div class="box-body">

              <?php if (validation_errors()): ?>
                <div id="toast-validation-msg" style="display:none;"><?php echo strip_tags(validation_errors()); ?></div>
              <?php endif; ?>

              <div class="form-group">
                <label for="title">Title <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="title" name="title" placeholder="Enter blog title"
                  value="<?php echo set_value('title', $blog['title']); ?>" required autocomplete="off">
              </div>

              <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="category">Category <span class="text-danger">*</span></label>
                    <select class="form-control" id="category" name="category" required>
                      <option value="">Select Category</option>
                      <option value="Insurance Guide" <?php echo set_select('category', 'Insurance Guide', $blog['category'] == 'Insurance Guide'); ?>>Insurance Guide</option>
                      <option value="CRM Tips" <?php echo set_select('category', 'CRM Tips', $blog['category'] == 'CRM Tips'); ?>>CRM Tips</option>
                      <option value="Investment" <?php echo set_select('category', 'Investment', $blog['category'] == 'Investment'); ?>>Investment</option>
                      <option value="Loan Management" <?php echo set_select('category', 'Loan Management', $blog['category'] == 'Loan Management'); ?>>Loan Management</option>
                      <option value="Product Update" <?php echo set_select('category', 'Product Update', $blog['category'] == 'Product Update'); ?>>Product Update</option>
                      <option value="Business Growth" <?php echo set_select('category', 'Business Growth', $blog['category'] == 'Business Growth'); ?>>Business Growth</option>
                    </select>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" class="form-control" id="author" name="author"
                      placeholder="Default: Insuraa Team" value="<?php echo set_value('author', $blog['author']); ?>"
                      autocomplete="off">
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label for="image">Featured Image</label>
                <?php if (!empty($blog['image'])): ?>
                  <div style="margin-bottom: 10px;">
                    <img src="<?php echo base_url($blog['image']); ?>" alt="Current blog-thumb"
                      style="max-width: 200px; border-radius: 4px; border: 1px solid #ddd; padding: 4px;">
                    <p class="text-muted"><small>Current Image</small></p>
                  </div>
                <?php endif; ?>
                <input type="file" id="image" name="image">
                <p class="help-block">Leave empty to keep current image. Formats supported: JPG, JPEG, PNG, GIF. Max
                  size 2MB.</p>
              </div>

              <div class="form-group">
                <label for="excerpt">Excerpt / Summary <span class="text-danger">*</span></label>
                <textarea class="form-control" id="excerpt" name="excerpt" rows="3" placeholder="Enter a brief summary"
                  required><?php echo set_value('excerpt', $blog['excerpt']); ?></textarea>
              </div>

              <div class="form-group">
                <label for="content">Full Content <span class="text-danger">*</span></label>
                <textarea class="form-control" id="content" name="content" rows="10"
                  placeholder="Enter full blog content (supports HTML tags)"
                  required><?php echo set_value('content', $blog['content']); ?></textarea>
                <p class="help-block"><i class="fa fa-info-circle"></i> You can use HTML tags (e.g.,
                  <code>&lt;p&gt;</code>, <code>&lt;h2&gt;</code>, <code>&lt;ul&gt;</code>,
                  <code>&lt;blockquote&gt;</code>) to style the blog content.</p>
              </div>

            </div>
            <!-- /.box-body -->

            <div class="box-footer">
              <button type="submit" class="btn btn-lg" style="background-color: #29449C;color: white;"><i class="fa fa-save"></i> Save Changes</button>
              <a href="<?php echo base_url('admin/blog') ?>" class="btn btn-lg"
                style="background-color: red;color: white;">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </section>
</div>
<!-- /.content-wrapper -->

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
  });
</script>