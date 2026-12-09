# Contributing

If you change the module, please send the change back as a pull request, even
if you made it only for your own installation. The MIT license does not
require it, but a fix that lands here reaches every aWh reseller and you
won't have to reapply it after each upgrade.

## Pull requests

1. Fork the repository and create a branch from `main`.
2. Make the change. Keep one pull request to one topic.
3. Test it on a WHMCS 8 or 9 installation running PHP 8.3, in the module's
   Test Mode (`api-dev.awh.hu`) where you can.
4. Open the pull request against `main` and describe what changes for the
   WHMCS admin or the client, and how you tested it.

Please keep in mind:

- New or changed client-facing text goes into all three language files in
  `lang/` (`english`, `german`, `hungarian`). If you can't translate a string,
  add the English text and say so in the pull request.
- The module has no dependencies besides what WHMCS ships. Don't add Composer
  packages or bundled libraries.
- Write commit messages in English.
- Never commit API tokens, customer data or real domain contact details, not
  even in tests or examples.

The CI runs `php -l` on every PHP file of the pull request.

## Bugs and questions

Open an issue with the WHMCS and PHP version, what you did, what you
expected and what happened. The WHMCS module log (**System Logs → Module
Log**, module `awh`) usually shows the API request that failed; the API token
is masked there, but check the excerpt for personal data before you paste it.

## Security issues

Don't report vulnerabilities in a public issue. Use **Report a
vulnerability** on the repository's **Security** tab instead.
