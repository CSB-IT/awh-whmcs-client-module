<?php

$path = '../../../assets/img/logo.png';
$type = pathinfo($path, PATHINFO_EXTENSION);
$data = file_get_contents($path);
$logobase64 = 'data:image/' . $type . ';base64,' . base64_encode($data);

$conntract = '
<!DOCTYPE html>
<html>
	<head>
		<title>' . $whmcs->get_lang('awh_contract') . '</title>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet" />
		<style>
			@page { margin-left: 1.4cm; margin-right: 1.4cm }
			h1 { margin-bottom: 0.21cm; }
			h3 { margin-top: 0.42cm; }
			p { margin-bottom: 0.21cm; font-size: 11pt; }
			HTML, BODY {
				font-family: "Open Sans";
				font-size: 10px;
				color: black;
			}

			TABLE {
				padding: 0px;
				margin: 0px;
				width: 100%;
				height: auto;
				border-collapse: collapse;
			}

			TD {
				padding: 2px;
			}

			TABLE.witnesses {
				border: 0px;
				margin-top: 1cm;
			}

			TABLE.witnesses TD {
				font-size: 12px;
			}

			TD.underline {
				border-bottom: 1px solid black;
			}
		</style>
	</head>
	<body>
	<div title="header">
		<img src="' . $logobase64 . '" alt="Logo" style="height: 40px">
	</div>
		<h1>' . $whmcs->get_lang('awh_contract') . '</h1>
		<h3>' . $whmcs->get_lang('awh_contractdomaininfo') . '</h3>
		<table>
			<tr>
				<td style="width: 20%;">' . $whmcs->get_lang("domainname") . ':</td>
				<td>' . $domainname . '</td>
			</tr>
		</table>
		<h3>' . $whmcs->get_lang('awh_ownercontact') . '</h3>
		<table>
			<tr>
				<td style="width: 20%;">' . $whmcs->get_lang('contactname') . ':</td>
				<td>' . $owner['name'] . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang('awh_ietldadditional') . ':</td>
				<td>' . $owner['idnumber'] . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang('domaindnsaddress') . ':</td>
				<td>' . $owner['address'] . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang("clientareaphonenumber") . ':</td>
				<td>' . $owner['phone'] . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang('clientareaemail') . ':</td>
				<td>' . $owner['email'] . '</td>
			</tr>
		</table>
		<h3>' . $whmcs->get_lang('awh_admincontact') . '</h3>
		<table>
			<tr>
				<td style="width: 20%;">' . $whmcs->get_lang('contactname') . ':</td>
				<td>' . $admin['name'] . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang('domaindnsaddress') . ':</td>
				<td>' . $admin['address'] . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang("clientareaphonenumber") . ':</td>
				<td>' . $admin['phone'] . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang('clientareaemail') . ':</td>
				<td>' . $admin['email'] . '</td>
			</tr>
		</table>

		<hr/>
		<p>' . $whmcs->get_lang('awh_preamble') . '</p>
		<ol type="a">' . $whmcs->get_lang('awh_contractdeclareagreement') . '</ol>
		<p style="margin-top: 0.1cm; margin-bottom: 0.1cm">' . $whmcs->get_lang('networkissuesdate') . ': ' . $owner['city'] . ', ' . date('Y-m-d H:m') . '</p>

		<table style="margin-top: 0.5cm; width: 100%; border: 0px;">
			<tr>
				<td></td>
				<td style="width: 50%;  text-align: center;">
					______________________________________
				</td>
			</tr>
			<tr>
				<td></td>
				<td style="text-align: center;">
					' .  $whmcs->get_lang('awh_ownersign') . '
				</td>
			</tr>
		</table>';

if (empty($company)) {
$conntract .= '		<table class="witnesses">
			<tr>
				<td style="width: 5%;"></td>
				<td style="width: 10%;">' . $whmcs->get_lang('awh_witness') . ' 1.</td>
				<td style="width: 30%;"></td>
				<td style="width: 10%;"></td>
				<td style="width: 10%;">' . $whmcs->get_lang('awh_witness') . ' 2.</td>
				<td style="width: 30%;"></td>
				<td style="width: 5%;"></td>
			</tr>
			<tr>
				<td></td>
				<td>' . $whmcs->get_lang('contactname') . ':</td>
				<td class="underline"></td>
				<td></td>
				<td>' . $whmcs->get_lang('contactname') . ':</td>
				<td class="underline"></td>
				<td></td>
			</tr>
			<tr>
				<td></td>
				<td>' . $whmcs->get_lang('domaindnsaddress') . ':</td>
				<td class="underline"></td>
				<td></td>
				<td>' . $whmcs->get_lang('domaindnsaddress') . ':</td>
				<td class="underline"></td>
				<td></td>
			</tr>
			<tr>
				<td></td>
				<td>' . $whmcs->get_lang('awh_signature') . ':</td>
				<td class="underline"></td>
				<td></td>
				<td>' . $whmcs->get_lang('awh_signature') . ':</td>
				<td class="underline"></td>
				<td></td>
			</tr>
		</table>';
}

$conntract .= '
	</body>
</html>';
