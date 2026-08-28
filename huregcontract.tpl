<?php

// Logo: resolve path relative to the module directory, not cwd
$logoPath = __DIR__ . '/logo.png';
if (file_exists($logoPath)) {
	$type = pathinfo($logoPath, PATHINFO_EXTENSION);
	$logobase64 = 'data:image/' . $type . ';base64,' . base64_encode(file_get_contents($logoPath));
} else {
	$logobase64 = '';
}

$logoHtml = $logobase64 ? '<img src="' . $logobase64 . '" alt="Logo" style="height: 40px">' : '';

$contract = '
<!DOCTYPE html>
<html>
	<head>
		<title>' . $whmcs->get_lang('awh_contract') . '</title>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
		<style>
			@page { margin-left: 1.4cm; margin-right: 1.4cm }
			h1 { margin-bottom: 0.21cm; }
			h3 { margin-top: 0.42cm; }
			p { margin-bottom: 0.21cm; font-size: 11pt; }
			HTML, BODY {
				font-family: "DejaVu Sans", sans-serif;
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
		' . $logoHtml . '
	</div>
		<h1>' . $whmcs->get_lang('awh_contract') . '</h1>
		<h3>' . $whmcs->get_lang('awh_contractdomaininfo') . '</h3>
		<table>
			<tr>
				<td style="width: 20%;">' . $whmcs->get_lang("domainname") . ':</td>
				<td>' . htmlspecialchars($domainname) . '</td>
			</tr>
		</table>
		<h3>' . $whmcs->get_lang('awh_ownercontact') . '</h3>
		<table>
			<tr>
				<td style="width: 20%;">' . $whmcs->get_lang('contactname') . ':</td>
				<td>' . htmlspecialchars($owner['name']) . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang('awh_ietldadditional') . ':</td>
				<td>' . htmlspecialchars($owner['idnumber']) . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang('domaindnsaddress') . ':</td>
				<td>' . htmlspecialchars($owner['address']) . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang("awh_phone") . ':</td>
				<td>' . htmlspecialchars($owner['phone']) . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang('awh_mail') . ':</td>
				<td>' . htmlspecialchars($owner['email']) . '</td>
			</tr>
			<tr>
				<td>' . $whmcs->get_lang('awh_factor_mail') . ':</td>
				<td>' . htmlspecialchars($owner['email']) . '</td>
			</tr>
		</table>
		<h3>' . $whmcs->get_lang('awh_admincontact') . '</h3>
		<p>' . $whmcs->get_lang('awh_admincontact_declaration') . '</p>

		<hr/>
		<p>' . $whmcs->get_lang('awh_preamble') . '</p>
		<ol type="a">' . $whmcs->get_lang('awh_contractdeclareagreement') . '</ol>
		<p style="margin-top: 0.1cm; margin-bottom: 0.1cm">' . $whmcs->get_lang('networkissuesdate') . ': ' . htmlspecialchars($owner['city']) . ', ' . date('Y-m-d H:i') . '</p>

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

if ($isIndividual) {
$contract .= '		<table class="witnesses">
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

$contract .= '
	</body>
</html>';
