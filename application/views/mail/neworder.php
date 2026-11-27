<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional //EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xmlns:v="urn:schemas-microsoft-com:vml" xmlns:o="urn:schemas-microsoft-com:office:office" lang="en" xml:lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html;charset=utf-8" />
<meta name="viewport" content="width=device-width" />
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<title>FMO Cards - New Client Registration Mail</title>
<style type="text/css">
p a{display: none;}
#outlook a {padding: 0;}
.ReadMsgBody {width: 100%;}
.ExternalClass {width: 100%;}
.ExternalClass * {line-height: 100%;}
body {margin: 0;padding: 0;-webkit-text-size-adjust: 100%;-ms-text-size-adjust: 100%;}
table,td {border-collapse: collapse;mso-table-lspace: 0pt;mso-table-rspace: 0pt;}
p {display: block;margin: 13px 0;}
</style>
<style type="text/css">
@media only screen and (max-width:480px) {@-ms-viewport {width: 320px;}@viewport {width: 320px;}}
</style>
<style type="text/css">
@media only screen and (min-width:480px) {.mj-column-per-100 {width: 100% !important;}}
</style>
</head>

<body style="background-color:#f9f9f9;">
<div style="background-color:#f9f9f9;">
<div style="background:#f9f9f9;background-color:#f9f9f9;margin:0px auto;max-width:600px;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#f9f9f9;background-color:#f9f9f9;width:100%;">
        <tbody>
            <tr>
                <td style="border-bottom:#333957 solid 5px;direction:ltr;font-size:0px;padding:0px;text-align:center;vertical-align:top;">
                </td>
            </tr>
        </tbody>
    </table>
</div>

<div style="background:#fff;background-color:#fff;margin:0px auto;max-width:600px;">

    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="background:#fff;background-color:#fff;width:100%;">
        <tbody>
            <tr>
                <td style="border:#dddddd solid 1px;border-top:0px;direction:ltr;font-size:0px;padding:20px 0;text-align:center;vertical-align:top;">
                    <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:bottom;width:100%;">
                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" style="vertical-align:bottom;" width="100%">
                           <tr>
                                <td align="center" style="font-size:0px;padding:10px 25px;word-break:break-word;">
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
                                        <tbody>
                                            <tr>
                                                <td style="width:100%;">
                                                    <center>
                                                        <img src="<?php echo base_url('assets/insuraa.png');?>" style="width:200px;"/>
                                                    </center>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td align="center" style="font-size:0px;padding:30px 5px;word-break:break-word;">
                                    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;border-spacing:0px;">
                                        <div style="font-family:'Helvetica Neue',Arial,sans-serif;font-size:20px;line-height:1;text-align:center;color:#222;font-weight:bold;color:#222">
                                            Welcome to Insuraa
                                            <br><br>Your Account is Successfully Created!
                                        </div>  
                                    </table>
                                </td>
                            </tr>
                            <br>
                            <tr>
                                <td align="left" style="font-size:0px;padding:10px 5px;word-break:break-word;">
                                    <table 0="[object Object]" 1="[object Object]" 2="[object Object]" border="0" style="cellspacing:0;color:#000;font-family:'Helvetica Neue',Arial,sans-serif;font-size:13px;line-height:22px;table-layout:auto;width:100%;">
                                        <tr style="border-top:1px solid #ecedee;border-bottom:1px solid #ecedee;text-align:left;padding:15px 0;">
                                            <td style="padding: 5px 15px 5px 0; font-weight:bold">Card Id : </td>
                                            <td style="padding: 0 0 0 15px; font-weight:normal" align="right"><?php echo @$id ?></td>
                                        </tr>
                                        <tr style="border-top:1px solid #ecedee;border-bottom:1px solid #ecedee;text-align:left;padding:15px 0;">
                                            <td style="padding: 5px 15px 5px 0; font-weight:bold">Name : </td>
                                            <td style="padding: 0 0 0 15px; font-weight:normal" align="right"><?php echo @$vname ?></td>
                                        </tr>
                                        <tr style="border-bottom:1px solid #ecedee;text-align:left;padding:15px 0;">
                                            <td style="padding: 5px 15px 5px 0; font-weight:bold">Email : </td>
                                            <td style="padding: 0 0 0 15px; font-weight:normal" align="right"><?php echo @$vemail ?></td>
                                        </tr>
                                        <tr style="border-bottom:1px solid #ecedee;text-align:left;padding:15px 0;">
                                            <td style="padding: 5px 15px 5px 0; font-weight:bold">Mobile : </td>
                                            <td style="padding: 0 0 0 15px; font-weight:normal" align="right"><?php echo @$vnumber ?></td>
                                        </tr>
                                        <tr style="border-bottom:1px solid #ecedee;text-align:left;padding:15px 0;">
                                            <td style="padding: 5px 15px 5px 0; font-weight:bold">Password : </td>
                                            <td style="padding: 0 0 0 15px; font-weight:normal" align="right"><?php echo @$pass ?></td>
                                        </tr>
                                        <?php
                                            $sitename = base_url().@$id.'/'.@$url;
                                        ?>
                                        <tr style="border-bottom:1px solid #ecedee;text-align:left;padding:15px 0;">
                                            <td style="padding: 5px 15px 5px 0; font-weight:bold">Card Link : </td>
                                            <td style="padding: 0 0 0 15px; font-weight:normal" align="right"><a target="_blank" href="<?php echo @$sitename ?>"><?php echo @$sitename ?></a></td>
                                        </tr>
                                        <tr style="border-bottom:1px solid #ecedee;text-align:left;padding:15px 0;">
                                            <td style="padding: 5px 15px 5px 0; font-weight:bold">Login Link : </td>
                                            <td style="padding: 0 0 0 15px; font-weight:normal" align="right"><a target="_blank" href="<?php echo base_url('login');?>"><?php echo base_url('login');?></a></td>
                                        </tr>
                                        <tr style="border-bottom:1px solid #ecedee;text-align:left;padding:15px 0;">
                                            <td style="padding: 5px 15px 5px 0; font-weight:bold">Date : </td>
                                            <td style="padding: 0 0 0 15px; font-weight:normal" align="right"><?php echo date('d-m-Y', strtotime(@$cdate)); ?></td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                            <tr>
                                <td align="left" style="font-size:0px;padding:10px 5px;word-break:break-word;padding-top:50px;">
                                    <div style="font-family:'Helvetica Neue',Arial,sans-serif;font-size:14px;line-height:20px;text-align:left;color:#222;">
                                        Best regards,<br>Team Insuraa,<br>
                                        <a href="<?php echo base_url();?>" style="color:#222">www.insuraa.in</a>
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>
<div style="margin:0px auto;max-width:600px;">
    <table align="center" border="0" cellpadding="0" cellspacing="0" role="presentation" style="width:100%;">
        <tbody>
            <tr>
                <td style="direction:ltr;font-size:0px;padding:20px 0;text-align:center;vertical-align:top;">
                    <div class="mj-column-per-100 outlook-group-fix" style="font-size:13px;text-align:left;direction:ltr;display:inline-block;vertical-align:bottom;width:100%;">
                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                            <tbody>
                                <tr>
                                    <td style="vertical-align:bottom;padding:0;">
                                        <table border="0" cellpadding="0" cellspacing="0" role="presentation" width="100%">
                                            <tr>
                                                <td align="center" style="font-size:0px;padding:0;word-break:break-word;">
                                                    <div style="font-family:'Helvetica Neue',Arial,sans-serif;font-size:12px;font-weight:300;line-height:1;text-align:center;color:#575757;">
                                                        © Copyright insuraa.in All Rights Reserved. Powered by <a href="https://shopnoecommerce.com/">SHOPNO ECOMMERCE PVT LTD</a>
                                                    </div>
                                                </td>
                                            </tr>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>
</div>
</body>
</html>