<?php
$current_url = uri_string();
?>

<aside class="main-sidebar">
  <section class="sidebar">
    <ul class="sidebar-menu" data-widget="tree">

      <!-- Dashboard -->
      <li class="<?= ($current_url == 'dashboard' || $current_url == 'admin/dashboard') ? 'active' : ''; ?>">
        <a href="<?= base_url('dashboard'); ?>">
          <i class="fa fa-dashboard"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <!-- Blogs -->
      <li class="<?= (strpos($current_url, 'admin/blog') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/blog'); ?>">
          <i class="fa fa-newspaper-o"></i>
          <span>Manage Blogs</span>
        </a>
      </li>

      <!-- Dynamic Routes -->
      <li class="<?= (strpos($current_url, 'admin/dynamic-route') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/dynamic-route'); ?>">
          <i class="fa fa-link"></i>
          <span>Dynamic Pages</span>
        </a>
      </li>

      <li class="<?= (strpos($current_url, 'admin/faq') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/faq'); ?>">
          <i class="fa fa-question-circle"></i>
          <span>FAQs</span>
        </a>
      </li> 

      <li class="<?= (strpos($current_url, 'admin/feature') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/feature'); ?>">
          <i class="fa fa-star"></i>
          <span>Features</span>
        </a>
      </li>

      <li class="<?= (strpos($current_url, 'admin/review') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/review'); ?>">
          <i class="fa fa-star-half-o"></i>
          <span>Reviews</span>
        </a>
      </li>

      <li class="<?= (strpos($current_url, 'admin/policy') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/policy'); ?>">
          <i class="fa fa-file-text-o"></i>
          <span>Policy</span>
        </a>
      </li>

      <li class="<?= (strpos($current_url, 'admin/home-slider') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/home-slider'); ?>">
          <i class="fa fa-sliders"></i>
          <span>Home Sliders</span>
        </a>
      </li>

      <li class="<?= (strpos($current_url, 'admin/customer-mobile-app') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/customer-mobile-app'); ?>">
          <i class="fa fa-mobile"></i>
          <span>Customer Mobile App</span>
        </a>
      </li>
      <li class="<?= (strpos($current_url, 'admin/agent-mobile-app') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/agent-mobile-app'); ?>">
          <i class="fa fa-mobile"></i>
          <span>Agent Mobile App</span>
        </a>
      </li>


      <li class="<?= (strpos($current_url, 'admin/setting') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/setting'); ?>">
          <i class="fa fa-cog"></i>
          <span>Settings</span>
        </a>
      </li>
      <li class="<?= (strpos($current_url, 'admin/video-loop') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('admin/video-loop'); ?>">
          <i class="fa fa-video-camera"></i>
          <span>Video Loop (Reels)</span>
        </a>
      </li>

      <!-- Edit Profile -->
      <!-- <li class="<?= (strpos($current_url, 'users/setting') === 0) ? 'active' : ''; ?>">
        <a href="<?= base_url('users/setting'); ?>">
          <i class="fa fa-cog"></i>
          <span>Edit Profile</span>
        </a>
      </li> -->

      <!-- Logout -->
      <li>
        <a href="<?= base_url('auth/logout'); ?>">
          <i class="glyphicon glyphicon-log-out"></i>
          <span>Logout</span>
        </a>
      </li>

    </ul>
  </section>
</aside>

<style>
  /* Remove underline/border from sidebar menu */
  .sidebar-menu>li>a {
    border-left: 3px solid transparent !important;
    border-bottom: none !important;
    text-decoration: none !important;
  }

  .sidebar-menu>li.active>a {
    border-left: 3px solid #3c8dbc !important;
    /* Active menu only */
    text-decoration: none !important;
  }

  .sidebar-menu>li>a:hover {
    text-decoration: none !important;
  }
</style>