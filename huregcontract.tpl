<?php

// Logo: resolve path relative to the module directory
$logoPath = __DIR__ . '/logo.png';
if (file_exists($logoPath)) {
	$type = pathinfo($logoPath, PATHINFO_EXTENSION);
	$logobase64 = 'data:image/' . $type . ';base64,' . base64_encode(file_get_contents($logoPath));
} else {
	$logobase64 = '';
}

$logoHtml = $logobase64 ? '<img src="' . $logobase64 . '" alt="Logo" style="height: 40px;">' : '';

$contract = '
<style>
	h1 { margin-bottom: 2mm; font-size: 16pt; }
	h3 { margin-top: 4mm; font-size: 12pt; }
	p { margin-bottom: 2mm; font-size: 11pt; }
	td { padding: 2px; }
</style>

<div>' . $logoHtml . '</div>

<h1>' . $whmcs->get_lang('awh_contract') . '</h1>

<h3>' . $whmcs->get_lang('awh_contractdomaininfo') . '</h3>
<table cellpadding="2">
	<tr>
		<td width="20%">' . $whmcs->get_lang("domainname") . ':</td>
		<td>' . htmlspecialchars($domainname) . '</td>
	</tr>
</table>

<h3>' . $whmcs->get_lang('awh_ownercontact') . '</h3>
<table cellpadding="2">
	<tr>
		<td width="20%">' . $whmcs->get_lang('contactname') . ':</td>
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
<p>' . $whmcs->get_lang('networkissuesdate') . ': ' . htmlspecialchars($owner['city']) . ', ' . date('Y-m-d H:i') . '</p>

<br/><br/>
<table cellpadding="2">
	<tr>
		<td width="50%">&nbsp;</td>
		<td width="50%" align="center">______________________________________</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td align="center">' . $whmcs->get_lang('awh_ownersign') . '</td>
	</tr>
</table>';

if ($isIndividual) {
$contract .= '
<br/><br/>
<table cellpadding="4">
	<tr>
		<td width="5%">&nbsp;</td>
		<td width="10%"><b>' . $whmcs->get_lang('awh_witness') . ' 1.</b></td>
		<td width="30%">&nbsp;</td>
		<td width="10%">&nbsp;</td>
		<td width="10%"><b>' . $whmcs->get_lang('awh_witness') . ' 2.</b></td>
		<td width="30%">&nbsp;</td>
		<td width="5%">&nbsp;</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td>' . $whmcs->get_lang('contactname') . ':</td>
		<td style="border-bottom: 1px solid black;">&nbsp;</td>
		<td>&nbsp;</td>
		<td>' . $whmcs->get_lang('contactname') . ':</td>
		<td style="border-bottom: 1px solid black;">&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td>' . $whmcs->get_lang('domaindnsaddress') . ':</td>
		<td style="border-bottom: 1px solid black;">&nbsp;</td>
		<td>&nbsp;</td>
		<td>' . $whmcs->get_lang('domaindnsaddress') . ':</td>
		<td style="border-bottom: 1px solid black;">&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
	<tr>
		<td>&nbsp;</td>
		<td>' . $whmcs->get_lang('awh_signature') . ':</td>
		<td style="border-bottom: 1px solid black;">&nbsp;</td>
		<td>&nbsp;</td>
		<td>' . $whmcs->get_lang('awh_signature') . ':</td>
		<td style="border-bottom: 1px solid black;">&nbsp;</td>
		<td>&nbsp;</td>
	</tr>
</table>';
}
