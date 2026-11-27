 <style>
    ul.list-unstyled{
      margin-top: 0px;
      background: #fff;
      color: #000;
    }
    .list-unstyled li{
      padding: 12px;
      cursor: pointer;
      color: black;
    }
    .list-unstyled li:hover{
      background: #f0f0f0;
    }
 </style>
 
 <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <!--<h1>-->
      <!--  User-->
      <!--  <small>Profile</small>-->
      <!--</h1>-->
      <!--<ol class="breadcrumb">-->
      <!--  <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>-->
      <!--  <li class="active">Profile</li>-->
      <!--</ol>-->
    </section>

    <!-- Main content -->
    <section class="content">
      <!-- Small boxes (Stat box) -->
      <div class="row">
        <div class="col-md-12 col-xs-12">

          <div class="box">
            <!-- /.box-header -->
            <div class="box-body">
              <input type="search" name="search" id="search" class="form-control" placeholder="Enter Code" style="    border: 2px solid #222d32;margin-bottom: 10px;" autocomplete="off">
              <div id="cclist"></div>
              <table class="table table-bordered table-condensed table-hovered" style="font-size: 20px;font-weight: 600;">
                <!--<tr>-->
                <!--  <th>Sheet Name ( Lot No )</th>-->
                <!--  <td><span id="aa1"></span></td>-->
                <!--</tr>-->
                <tr>
                  <th>Code</th>
                  <td><span id="aa2"></span></td>
                </tr>
                <tr>
                  <th>A</th>
                  <td><span id="aa3"></span></td>
                </tr>
                <tr>
                  <th>B</th>
                  <td><span id="aa4"></span></td>
                </tr>
                <tr>
                  <th>C</th>
                  <td><span id="aa5"></span></td>
                </tr>
                <tr>
                  <th>D</th>
                  <td><span id="aa6"></span></td>
                </tr>
                <tr>
                  <th>E</th>
                  <td><span id="aa7"></span></td>
                </tr>
                <tr>
                  <th>F</th>
                  <td><span id="aa8"></span></td>
                </tr>
                <tr>
                  <th>G</th>
                  <td><span id="aa9"></span></td>
                </tr>
                <tr>
                  <th>H</th>
                  <td><span id="aa10"></span></td>
                </tr>
                <tr>
                  <th>I</th>
                  <td><span id="aa11"></span></td>
                </tr>
                <tr>
                  <th>J</th>
                  <td><span id="aa12"></span></td>
                </tr>
                <tr>
                  <th>K</th>
                  <td><span id="aa13"></span></td>
                </tr>
                <tr>
                  <th>L</th>
                  <td><span id="aa14"></span></td>
                </tr>
                <tr>
                  <th>M</th>
                  <td><span id="aa15"></span></td>
                </tr>
                <tr>
                  <th>N</th>
                  <td><span id="aa16"></span></td>
                </tr>
                <tr>
                  <th>O</th>
                  <td><span id="aa17"></span></td>
                </tr>
                <tr>
                  <th>P</th>
                  <td><span id="aa18"></span></td>
                </tr>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- col-md-12 -->
      </div>
      <!-- /.row -->
      

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <script type="text/javascript">
    $(document).ready(function() {
      $("#searchNav").addClass('active');
    });
  </script>
  <script>
  $(document).ready(function(){
      // coustomer
      $("#search").on("keyup", function(){
        var cc = $(this).val();
        if (cc !=="") {
          $.ajax({
            url:"<?php echo base_url('users/cc_info');?>",
            type:"POST",
            cache:false,
            data:{cc:cc},
            success:function(data){
              $("#cclist").html(data);
              $("#cclist").fadeIn();
            }  
          });
        }else{
          $("#cclist").html("");  
          $("#cclist").fadeOut();
        }
      });
  });

  $(document).on("click","#cc li", function(){
    $('#search').val($(this).text());
    $('#cclist').fadeOut("fast");
        var val = $(this).text();
        $.ajax({
            url:"<?php echo base_url('users/cc_single_info');?>",
            type:"POST",
            cache:false,
            data:{val:val},
            success:function(data){
              var aa = JSON.parse(data);
              // $("#aa1").html(aa['sheet_id']);
              $("#aa2").html(aa['code']);
              $("#aa3").html(aa['a']);
              $("#aa4").html(aa['b']);
              $("#aa5").html(aa['c']);
              $("#aa6").html(aa['d']);
              $("#aa7").html(aa['e']);
              $("#aa8").html(aa['f']);
              $("#aa9").html(aa['g']);
              $("#aa10").html(aa['h']);
              $("#aa11").html(aa['i']);
              $("#aa12").html(aa['j']);
              $("#aa13").html(aa['k']);
              $("#aa14").html(aa['l']);
              $("#aa15").html(aa['m']);
              $("#aa16").html(aa['n']);
              $("#aa17").html(aa['o']);
              $("#aa18").html(aa['p']);
            }  
        });
        
  });
</script>

 
