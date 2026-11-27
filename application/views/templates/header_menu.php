<style type="text/css">
  .navbar-nav .user-menu {
    background-color: #ff9b00;
  }

  .navbar-nav .dropdown {
    background-color: #ff9b00;
  }

  .skin-blue .main-header li.user-header {
    background-color: #ff9b00;
  }

  .main-header .navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .main-header .sidebar-toggle {
    order: 1;
    float: none;
  }

  .navbar-custom-menu {
    margin-left: auto;
    order: 2;
  }
</style>
<header class="main-header">
  <!-- Logo -->
  <a href="<?php echo base_url(); ?>" class="logo">
    <!-- mini logo for sidebar mini 50x50 pixels -->
    <span class="logo-mini"><img src="<?php echo base_url('assets/favicon.png'); ?>"
        style="width:30px;padding-top: 5px;"></span>
    <!-- logo for regular state and mobile devices -->
    <span class="logo-lg"><img src="<?php echo base_url('assets/insuraa.png'); ?>" style="width:150px"></span>
  </a>

  <!-- Header Navbar: style can be found in header.less -->
  <nav class="navbar navbar-static-top">
    <!-- Sidebar toggle button-->
    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
      <span class="sr-only">Toggle navigation</span>
    </a>
    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">

        <?php
        $user_id = $this->session->userdata('id');
        $username = $this->session->userdata('username');
        $join_date = $this->session->userdata('join_date');
        $datetime = explode(" ", $join_date);
        ?>
        <!-- User Account: style can be found in dropdown.less -->
        <li class="dropdown user user-menu">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            <img src="<?= base_url('assets/images/user.png') ?>" class="user-image">
            <span class="hidden-xs" style="color: black;"><?= $username ?></span>
          </a>

          <ul class="dropdown-menu">
            <!-- User image -->
            <li class="user-header">
              <img src="<?php echo base_url(); ?>assets/images/user.png" class="img-circle" alt="User Image">
              <p style="font-size:18px;font-weight:600;text-transform:uppercase;color: #333;">
                <?php echo $username; ?>
                <br>
                <?php echo $join_date; ?>
              </p>
            </li>

            <li class="user-footer">
              <div class="pull-left">
                <a href="<?php echo base_url('users/profile/') ?>" class="btn btn-default btn-flat">Profile</a>
              </div>
              <div class="pull-right">
                <a href="<?php echo base_url('auth/logout') ?>" class="btn btn-default btn-flat">Sign out</a>
              </div>
            </li>
          </ul>
        </li>

      </ul>
    </div>
  </nav>
</header>
<!-- Left side column. contains the logo and sidebar -->