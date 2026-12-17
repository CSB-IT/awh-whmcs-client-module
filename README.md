# aWh Registrar Module for WHMCS

A WHMCS registrar module that connects your WHMCS installation to the aWh
domain reseller API. It registers, transfers, renews and manages domains, with
extra support for Hungarian `.hu` domains.

## Requirements

| Component | Version |
| --- | --- |
| WHMCS | 8.x or 9.x |
| PHP | 8.3 (with the cURL extension) |

The module is tested with WHMCS 8 and 9 on PHP 8.3. It has no other
dependencies: PDF contracts are generated with the TCPDF library that ships
with WHMCS.

You also need an aWh reseller account and its API token.

## Features

- Domain registration, transfer and renewal
- Domain and transfer status synchronisation (expiry date, status)
- Nameserver management (up to 5 nameservers)
- Contact (WHOIS) details: view and modify
- EPP / auth code retrieval
- TLD and price import through the WHMCS registrar TLD sync (`.hu` prices are
  not imported)
- Extra registration fields for `.hu` (with its second-level zones), `.de`,
  `.sk` and the other TLDs that need them, such as `.eu`, `.fr`, `.it`, `.es`
  and `.us`
- English, German and Hungarian language strings

For `.hu` domains (`.hu` and its 31 second-level zones such as `.co.hu`):

- EPP code request and cancellation page in the client area
- Registry notifications page in the client area
- Extended contact data (identifier type and number) on the domain contacts
  page
- "Incomplete" and "deprecated" markers in the client area domain list, and a
  warning on the domain details page for domains that still need paperwork
- Admin domain page: registry flags (incomplete, deprecated, transfer or
  registry locked), EPP code status and contract status, plus a **Regenerate
  .hu contract** button that creates the contract again and sends it to the
  client in a new ticket
- Registration contract generated as a PDF and sent to the client in a
  support ticket when a deed-based domain is transferred in

## Installation

1. Download the latest release:
   <https://github.com/CSB-IT/awh-whmcs-client-module/releases/latest/download/awh-whmcs-module.zip>
2. Unpack it into `modules/registrars/` in your WHMCS root. The zip contains a
   single `awh` folder, so the module ends up in `modules/registrars/awh/`.
3. Load the extra domain fields by adding this line to
   `resources/domains/additionalfields.php` (create the file if it does not
   exist, starting with `<?php`):

   ```php
   include ROOTDIR . '/modules/registrars/awh/additionaldomainfields.inc.php';
   ```

4. Load the module's language strings by including the module's language file
   from the matching WHMCS override file. For Hungarian, add this line to
   `lang/overrides/hungarian.php` (create the file if it does not exist,
   starting with `<?php`):

   ```php
   include(ROOTDIR."/modules/registrars/awh/lang/hungarian.inc.php");
   ```

   Do the same for each language you use: `english.inc.php` in
   `lang/overrides/english.php` and `german.inc.php` in
   `lang/overrides/german.php`.
5. In the WHMCS admin area, open **System Settings → Domain Registrars**,
   activate **aWh Registrar Module for WHMCS** and fill in the settings below.
6. Assign the module as the registrar of the TLDs you sell under **System
   Settings → Domain Pricing**.

## Configuration

| Setting | Description |
| --- | --- |
| API Token | Bearer token of your aWh reseller account. |
| Folder for generated .hu contracts | Absolute path of a folder the web server can write to. Generated contract PDFs are stored here as `<domain>.pdf`. Keep it outside the public web root. |
| Support department ID for .hu contracts | ID of the support department in which the ticket carrying the contract is opened. Defaults to `1`. |
| Email template for .hu contracts | Name of the email template sent to the client together with the contract ticket. Defaults to `.hu doksi`. |
| Email template for conditionally registered .hu domains | Name of the email template sent to the client when a `.hu` registration turns Active. Defaults to `HUREG - Feltételesen bejegyzett állapot`. |
| Cache lifetime of the .hu status (minutes) | How long the client area reuses the `.hu` registry status of a domain before asking the API again. Defaults to `480` (8 hours); `0` turns the cache off. |
| Test Mode | When ticked, the module talks to the test API (`api-dev.awh.hu`) instead of the live one (`api.awh.hu`). |

### .hu contract prerequisites

The contract flow for deed-based `.hu` transfers uses these parts of your WHMCS
installation:

- The contract folder set above must exist and be writable.
- An email template of type **Domain** with the name given in the settings
  (`.hu doksi` by default). It receives the merge fields `ticket_tid` and
  `ticket_c`, which identify the support ticket.
- The support department given in the settings (ID 1 by default): the ticket
  holding the contract is opened there. The ticket text is written in the
  client's language.
- The contract carries your own branding: it prints `assets/img/logo.png`
  from your WHMCS root, if that file exists.

### Conditional registration email

When the domain sync turns a `.hu` domain from Pending Registration to Active,
the module sends the client the email template named in the settings
(`HUREG - Feltételesen bejegyzett állapot` by default). The domain is then
conditionally registered for 8 days, but already works. No email is sent if
WHMCS has no **Domain** template with that name, or if the domain sync is set
to only notify about changes. The template needs no custom merge fields, for
example:

```
Kedves {$client_first_name},

Ezúton értesítünk, hogy a korábban megrendelt {$domain_name} domain név "Feltételes használatba adás" állapotba került.

Ezen állapotban a domain név 8 napig fog maradni, majd ezután kerül végleges állapotban. Azonban ettől függetlenül a domain név technikailag már használható!

Köszönjük, hogy minket választottál!

{$signature}
```

## .hu status cache

The client area shows registry flags for `.hu` domains (incomplete,
document-based). To keep the domain list fast, the status of each domain is
cached in the WHMCS database for the lifetime set in the module settings. The
EPP code page and the admin domain page always read the live status and
refresh the cache.

The cache fills itself on the first page view. To fill it in advance, so that
no client waits for the API, run the bundled script from the command line:

```sh
php modules/registrars/awh/bin/populate-hu-cache.php
```

It refreshes every active or pending `.hu` domain registered through the
module and exits with a non-zero code if any domain failed. Options:

| Option | Description |
| --- | --- |
| `--domain=example.hu` | Refresh a single domain only. |
| `--whmcs-root=/path/to/whmcs` | WHMCS root folder, if the script cannot find it (for example when the module folder is a symlink). |
| `--quiet` | Print errors only. |

To keep the cache always warm, run it from cron more often than the cache
lifetime, for example every 4 hours with the default lifetime of 8 hours:

```cron
0 */4 * * * php /path/to/whmcs/modules/registrars/awh/bin/populate-hu-cache.php --quiet
```

To empty the cache, for example after changing data at the registry by hand,
run the second script. It removes the cached status of every domain from the
`tbltransientdata` table, or of one domain with `--domain`, and accepts the
same options:

```sh
php modules/registrars/awh/bin/clear-hu-cache.php
```

Both scripts only run from the command line; they refuse web requests.

## Upgrading

Unpack the new release over the existing `modules/registrars/awh/` folder.
The include lines from the installation keep working, so nothing else needs
to be redone.

## Troubleshooting

Every API request and response is recorded in the WHMCS module log
(**System Logs → Module Log**, enable debug logging first) under the module
name `awh`. The API token is masked in the log. Errors raised by the client
area hooks are written to the WHMCS activity log with the prefix `awh hook:`.

## Contributing

Changes are welcome as pull requests; see [CONTRIBUTING.md](CONTRIBUTING.md).

## License

[MIT](LICENSE), © CSB IT Bt.
