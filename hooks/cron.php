<?php

if (!defined("WHMCS"))
    die("This file cannot be accessed directly");

use WHMCS\Config\Setting;
use WHMCS\Database\Capsule;
use WHMCS\Domain\Domain;
use WHMCS\Module\Registrar;

/**
 * Sync the awh domains in Pending Registration status after every cron run.
 *
 * The built-in Domain Status Synchronisation task syncs at most 50 domains per
 * run and does not take the pending registrations first, so with a few
 * thousand domains it can take days until a new registration turns Active.
 * This applies the same updates as that task (status, expiry date, next due
 * date) to the pending registrations, and honours its settings.
 */
add_hook('AfterCronJob', 99, function ($vars) {

    if (!Setting::getValue('DomainSyncEnabled') || Setting::getValue('DomainSyncNotifyOnly')) {
        return;
    }

    $domains = Domain::where('registrar', 'awh')
        ->where('status', 'Pending Registration')
        ->get();

    if ($domains->isEmpty()) {
        return;
    }

    $registrar = new Registrar;
    if (!$registrar->load('awh')) {
        return;
    }

    foreach ($domains as $domain) {
        try {
            $registrar->setDomain($domain);
            $response = $registrar->call('Sync');

            // awh_Sync returns the expiry date only for active domains
            if (!empty($response['error']) || empty($response['active'])) {
                continue;
            }

            $update = ['status' => 'Active'];
            $syncedItems = ['Status Changed to Active'];
            $expiryDate = $response['expirydate'] ?? '';

            if ($expiryDate && $expiryDate != $domain->getRawOriginal('expirydate')) {
                $update['expirydate'] = $expiryDate;
                $update['reminders'] = '';
                $syncedItems[] = 'Expiry Date updated to ' . fromMySQLDate($expiryDate);
            }

            if ($expiryDate && Setting::getValue('DomainSyncNextDueDate')) {
                $nextDueDate = $expiryDate;
                if ($syncDueDateDays = (int) Setting::getValue('DomainSyncNextDueDateDays')) {
                    $nextDueDate = date('Y-m-d', strtotime($expiryDate . ' -' . $syncDueDateDays . ' days'));
                }
                if ($nextDueDate != $domain->getRawOriginal('nextduedate')) {
                    $update['nextduedate'] = $nextDueDate;
                    $update['nextinvoicedate'] = $nextDueDate;
                    $syncedItems[] = 'Next Due Date updated to ' . fromMySQLDate($nextDueDate);
                }
            }

            Capsule::table('tbldomains')
                ->where('id', $domain->id)
                ->update($update);

            logActivity('Domain Sync (awh pending registrations): ' . $domain->domain . ': ' . implode(', ', $syncedItems), $domain->clientId);
        } catch (\Throwable $e) {
            logActivity('Domain Sync (awh pending registrations): ' . $domain->domain . ': ' . $e->getMessage());
        }
    }

});
