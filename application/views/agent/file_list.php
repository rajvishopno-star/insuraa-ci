<?php
$folderPath = FCPATH . 'uploads/agent_' . $this->session->userdata('dcard_id') . '/' . $folder;
$files = is_dir($folderPath) ? array_diff(scandir($folderPath), array('.', '..')) : [];

foreach ($files as $file) {
    $fullPath = $folderPath . '/' . $file;
    $fileUrl = base_url('uploads/agent_'.$this->session->userdata('dcard_id').'/'.$folder.'/'.$file);
    
    if (is_dir($fullPath)) {
        $icon = base_url('assets/icons/folder.png');
        $clickAction = "openFolder('$folder/$file')";
    } else {
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        switch ($ext) {
            case 'jpg': case 'jpeg': case 'png': $icon = base_url('assets/icons/img.png'); break;
            case 'pdf': $icon = base_url('assets/icons/pdf.png'); break;
            case 'txt': $icon = base_url('assets/icons/txt.png'); break;
            case 'xls': case 'xlsx': $icon = base_url('assets/icons/xls.png'); break;
            default: $icon = base_url('assets/icons/file.png'); break;
        }
        $clickAction = "window.location.href='$fileUrl'";
    }

    echo "<div class='file-item' onclick=\"$clickAction\">
            <div class='file-icon'><img src='$icon'></div>
            <div class='file-name'>$file</div>
          </div>";
}
?>
