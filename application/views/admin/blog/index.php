<!-- Toastr CSS (add once in your admin layout/header if not already included) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.css">
<!-- SweetAlert2 CSS (add once in your admin layout/header if not already included) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<style>
.action-btns {
    display: flex;
    flex-wrap: nowrap;
    gap: 6px;
}
.action-btns .btn {
    white-space: nowrap;
    padding: 4px 10px;
    font-size: 12px;
}
.action-btns .btn i {
    /* margin-right: 3px; */
}
table.table td {
    vertical-align: middle;
}
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>
      Manage Blogs
      <small></small>
    </h1>
    <ol class="breadcrumb">    
      <a href="<?php echo base_url('admin/blog/create') ?>" class="btn btn-primary"><i class="fa fa-plus"></i> Add Blog</a>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-md-12 col-xs-12">

        <!-- Flash messages are now shown as toasts instead of a static alert box -->
        <?php if($this->session->flashdata('success')): ?>
          <div id="toast-success-msg" style="display:none;"><?php echo $this->session->flashdata('success'); ?></div>
          <?php $this->session->unset_userdata('success'); ?>
        <?php elseif($this->session->flashdata('error')): ?>
          <div id="toast-error-msg" style="display:none;"><?php echo $this->session->flashdata('error'); ?></div>
          <?php $this->session->unset_userdata('error'); ?>
        <?php endif; ?>

        <div class="box">
          <div class="box-header">
            <h3 class="box-title">Blogs List</h3>
          </div>
          <!-- /.box-header -->
          <div class="box-body">
            <table class="table table-bordered table-striped">
              <thead>
              <tr>
                <th style="width: 80px;">Thumbnail</th>               
                <th style="text-align: center;">Title</th>
                <th style="text-align: center;">Category</th>
                <th style="text-align: center;">Author</th>
                <th style="text-align: center;">Date</th>
                <th style="width: 170px;">Action</th>
              </tr>
              </thead>
              <tbody>
                <?php if(!empty($blogs)): ?>
                  <?php foreach($blogs as $row): ?>
                    <tr>
                      <td  style="text-align: center;">
                        <img src="<?php echo base_url($row['image']); ?>" alt="blog-thumb" style="width: 60px; height: 45px; object-fit: cover; border-radius: 4px;">
                      </td>
                      <td style="text-align: center;">
                        <?php echo htmlspecialchars($row['title']); ?>
                        <!-- <br> -->
                        <!-- <small class="text-muted"><a href="<?php echo base_url('blog/' . $row['slug']); ?>" target="_blank">View Post <i class="fa fa-external-link"></i></a></small> -->
                      </td>
                      <td style="text-align: center;"><?php echo htmlspecialchars($row['category']); ?></td>
                      <td style="text-align: center;"><?php echo htmlspecialchars($row['author']); ?></td>
                      <td style="text-align: center;"><?php echo htmlspecialchars($row['date']); ?></td>
                      <td style="text-align: center;">
                        <div class="action-btns">
                          <a href="<?php echo base_url('admin/blog/edit/' . $row['id']); ?>" class="btn btn-warning"><i class="fa fa-pencil"></i></a>
                          <a href="javascript:void(0);" class="btn btn-danger btn-delete-blog" data-url="<?php echo base_url('admin/blog/delete/' . $row['id']); ?>" data-title="<?php echo htmlspecialchars($row['title']); ?>"><i class="fa fa-trash"></i></a>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="text-center">No blog posts found.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
<!-- /.content-wrapper -->

<!-- Toastr JS (add once in your admin layout/footer if not already included) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/2.1.4/toastr.min.js"></script>
<!-- SweetAlert2 JS (add once in your admin layout/footer if not already included) -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(function () {
  toastr.options = {
    closeButton: true,
    progressBar: true,
    positionClass: "toast-top-right",
    timeOut: 3500
  };

  var successMsg = $('#toast-success-msg').length ? $('#toast-success-msg').text().trim() : '';
  var errorMsg = $('#toast-error-msg').length ? $('#toast-error-msg').text().trim() : '';

  if (successMsg) {
    toastr.success(successMsg);
  }
  if (errorMsg) {
    toastr.error(errorMsg);
  }

  // SweetAlert2 confirmation before delete
  $('.btn-delete-blog').on('click', function () {
    var deleteUrl = $(this).data('url');
    var blogTitle = $(this).data('title');

    Swal.fire({
      title: 'Delete this blog post?',
      html: 'This action cannot be undone.',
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
});
</script>