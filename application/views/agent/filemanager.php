<?php
$agent_id = $this->session->userdata('dcard_id');
?>
<style>
    .contentt{
        width: 100%;
        height: 90vh;
        padding: 0px 15px;
        background-color: #fff;
        border: 1px solid #ddd;
    }
    .file-manager-container{
        width: 100%;
        height: 90vh;
        border: none;
    }
</style>

<div class="content-wrapper">
    <section class="contentt">
        <div class="row">
            <iframe src="<?= base_url('filemanager/index.php?agent_id=' . $agent_id) ?>" class="file-manager-container"></iframe>
        </div>
    </section>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $("#Filemanager").addClass('active');
    });
</script>
