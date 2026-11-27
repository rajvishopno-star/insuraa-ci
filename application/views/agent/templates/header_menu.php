<style type="text/css">
  .navbar-nav .user-menu{
    background-color: #ff9b00;
  }
  .navbar-nav .dropdown{
    background-color: #ff9b00; 
  }
  .skin-blue .main-header li.user-header {
    background-color: #ff9b00;
  }
  .dropdown .dropdown-toggle{
      background-color: #fff;
    border: none;
  }
  .skin-blue .main-header .navbar .nav>li>a:hover, .skin-blue .main-header .navbar .nav>li>a:active, .skin-blue .main-header .navbar .nav>li>a:focus, .skin-blue .main-header .navbar .nav .open>a, .skin-blue .main-header .navbar .nav .open>a:hover, .skin-blue .main-header .navbar .nav .open>a:focus, .skin-blue .main-header .navbar .nav>.active>a {
    background: rgb(255 255 255 / 10%);
    color: #ffffff;
}
.skin-blue .main-header .navbar .nav>li>a {
    color: #fff;
    border-left: none;
}
.navbar-nav .dropdown {
    background-color: #ffffff !important;
}
.navbar-custom-menu>.navbar-nav>li>.dropdown-menu {
    border: none;
    margin-top: 18px;
}
.sidebar-menu li.active a {
    position: relative;
    color: #fff; /* Active menu text color */
    font-weight: bold;
}

.sidebar-menu li.active a::after {
    content: "\f105";
    font-family: "FontAwesome";
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #29449c;
}
.sidebar-menu li:hover a::after {
    content: "\f105";
    font-family: "FontAwesome";
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: #29449c;
}

.skin-blue .sidebar-menu>li>a {
    margin: 0px 5px;
    padding: 12px;
}
.skin-blue .sidebar-menu>li.active>a {
    margin: 0px 5px;
    padding: 12px;
    background-color: #29449c1c !important;
    border-radius: 0px 5px 5px 0px;
}
.skin-blue .sidebar-menu>li:hover>a {
    margin: 0px 5px;
    padding: 12px;
    background-color: #29449c1c !important;
    border-radius: 0px 5px 5px 0px;
}
</style>
<header class="main-header">
    <!-- Logo -->
    <a href="<?php echo base_url();?>" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><img src="<?php echo base_url('assets/favicon.png');?>" style="width:30px;padding-top: 5px;"></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><img src="<?php echo base_url('assets/insuraa.png');?>" style="width:150px"></span>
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
            $name = $this->db->select('vname,email')->where('id',$user_id)->get('tbl_admin')->row_array();
        ?>    
          <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="<?php echo base_url() ;?>assets/images/user.png" class="user-image" alt="User Image">
              <span class="hidden-xs" style="font-size:18px;font-weight:600;text-transform:uppercase;color: #333;"><?php echo $username ;?></span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="<?php echo base_url() ;?>assets/images/user.png" class="img-circle" alt="User Image">
                <p style="font-size:18px;font-weight:600;text-transform:uppercase;color: #333;">
                  <?php echo $name['vname'];?>
                  <br>
                  <?php echo $name['email'];?>
                </p>
              </li>
              
              <li class="user-footer">
                <div class="pull-left">
                    <a href="<?php echo base_url('agent/profile') ?>" class="btn btn-default btn-flat">Edit Profile</a>
                </div>
                <div class="pull-right">
                  <a href="<?php echo base_url('agent/logout') ?>" class="btn btn-default btn-flat">Log out</a>
                </div>
              </li>
            </ul>
          </li>
         
        </ul>
      </div>
    </nav>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  