# AWH WHMCS registrar module

WHMCS registrar module for the AWH domain reseller API (`api.awh.hu`). It is
installed into a WHMCS instance as `modules/registrars/awh/`, so the module
name, the function prefix (`awh_`) and the top-level folder of the release zip
are all `awh`.

## Layout

| Path | Purpose |
| --- | --- |
| `awh.php` | Module entry point: all `awh_*` registrar functions, with a `// Version: YYYYMMDD` comment at the top. |
| `lib/ApiClient.php` | REST client (`WHMCS\Module\Registrar\Awh\ApiClient`). Live: `https://api.awh.hu`, test mode: `https://api-dev.awh.hu`. Build it with `ApiClient::fromParams($params)`. |
| `lib/ApiConnectionException.php` | Thrown by `ApiClient` when the API cannot be reached (cURL error), so callers can tell it apart from API errors. |
| `lib/HuregStatusCache.php` | Cache for the .hu registry status (`/domains/{domain}/hureg/full-info`), stored in WHMCS transient data. Client-area hooks read through `get()`; code that needs live data uses `refresh()`; actions that change the status call `forget()`. |
| `lib/HuDomain.php` | Helpers for .hu domains shared by `awh.php` and the hooks. `HuDomain::flag()` reads a registry flag from a hureg result; the API sends flags as booleans or as `'true'`/`'false'` strings, so never test them directly. |
| `bin/populate-hu-cache.php` | CLI-only script that warms that cache for all .hu domains (for cron). |
| `bin/clear-hu-cache.php` | CLI-only script that deletes the cached statuses (`awh.hureg.*` rows in `tbltransientdata`). |
| `bin/bootstrap.php` | Shared start-up of the CLI scripts: CLI guard, options, WHMCS `init.php`. |
| `additionaldomainfields.inc.php` | Extra per-TLD registration fields: .hu, .de, .sk, and the other TLDs that need them (`awh_tld_*` strings). |
| `hooks.php`, `hooks/mod_clientarea.php` | Client-area hooks (`ClientAreaFooterOutput`, `ClientAreaPageDomains`, `ClientAreaDomainDetailsOutput`). |
| `huregcontract.tpl` | .hu registration contract, rendered to PDF by `awh_huregcontract()`. |
| `epp.tpl`, `notifications.tpl`, `templates/` | Client-area pages for the custom buttons (EPP code, registry notifications, domain contacts). |
| `assets/` | JS/CSS for the client-area pages. |
| `lang/` | `english`, `german`, `hungarian` strings; keep all three in sync. |
| `README.md`, `CONTRIBUTING.md`, `LICENSE` | User documentation (shipped in the zip), contribution guide, MIT license. |
| `.github/` | CI and release workflow, Dependabot config. Not shipped. |

## Things to know when changing code

- No bundled dependencies and no Composer install step: `composer.json` is an
  empty object. PDF generation uses TCPDF, which WHMCS ships. Older releases
  bundled mPDF (`vendor/`, up to 2025-01-06) and then dompdf (`dompdf/`, up to
  2026-04-01); both were removed.
- The module talks to the AWH REST API v2. Domain details come from the
  generalized `/domains/{domain}/info` endpoint.
- `HuDomain::isTld()` (and `HuDomain::isDomain()` for full names) lists
  `hu` plus the 31 second-level .hu zones; .hu domains have their own flows
  (contract PDF, EPP code, registry notifications).
- `awh_RegisterDomain` and `awh_TransferDomain` return a success status array,
  not an empty array.
- The fields of the other TLDs and their `awh_tld_*` strings are generated
  by an internal tool on the AWH side, and the order passes them on
  unchanged: do not edit their names, values or conditions by hand.
  `awh_AdditionalDomainFields()` removes WHMCS's built-in fields of every
  TLD the module defines fields for.
- Older commit messages are in Hungarian, newer ones in English; write new
  ones in English.

## GitHub repository

- Repository: `CSB-IT/awh-whmcs-client-module` on github.com, **public**,
  [MIT](../LICENSE) licensed (copyright CSB IT Bt.). `CONTRIBUTING.md` asks
  people who change the module to send the change back as a pull request.
- It lived on GitLab (`csbitbt/whmcs/awh-whmcs-client-module`) until
  2026-12-09; that project was deleted after the move. During the move the
  history was rewritten so that every commit and tag carries
  `charlie <info@awh.hu>`; the SHAs differ from the GitLab ones.
- Everything is public: code, history, commit and tag messages. Commit with
  `info@awh.hu` (set as the local `user.email` of the clone), never with a
  personal address, and keep internal details out of commits and release
  notes.
- Only `main` exists. Releases are tags named by date (`YYYY-MM-DD`), and the
  annotated tag message becomes the release notes.
- `gh` is logged in as an admin of the `CSB-IT` organization and is the way to
  inspect or change repository settings.

## CI and release pipeline (`.github/workflows/ci.yml`)

1. `lint` runs `php -l` on every tracked PHP file, on pushes to `main`, on
   pull requests and on release tags.
2. `release` runs on date tags only, after `lint`. It builds
   `awh-whmcs-module.zip` with `git archive --prefix=awh/`, fails if the zip
   contains a repo-only file, and creates the release with
   `gh release create`, the zip attached as an asset.

Public download URLs:

- Per release: `https://github.com/CSB-IT/awh-whmcs-client-module/releases/download/<tag>/awh-whmcs-module.zip`
- Newest: `https://github.com/CSB-IT/awh-whmcs-client-module/releases/latest/download/awh-whmcs-module.zip`

Rules for the package:

- It must never contain `.claude/`, any `.git*` file or folder (`.github/`,
  `.gitignore`, ...) or `.DS_Store`. These are excluded by the pathspecs on
  the `git archive` line; a new repo-only file or folder has to be added there.
  `LICENSE` must stay in the zip (the MIT license requires the notice in every
  copy).
- `actions/checkout` drops the tag annotation, so `release` fetches the tag
  again before reading its message. The message is written to a file and
  passed with `--notes-file`; never inline it into a script, a quote or
  backtick in it would break the job.
- Actions are pinned to a commit SHA; Dependabot (`.github/dependabot.yml`)
  proposes updates.

History: only the tags 2026-09-27 and 2026-11-09 have releases (as on
GitLab before the move). They predate the workflow (a tag push runs the
workflow file of the tagged commit), so they were recreated on GitHub by hand
on 2026-12-09 from their tag messages and zips built from the tags with the
same `git archive` line; files and notes match the GitLab originals. The older
tags have no release.

## Making a release

1. Commit and push to `main`.
2. Create an annotated tag named with today's date, with the release notes as
   the message, and push it. The pipeline does the rest.
   - Markdown headings start with `#`, which git strips from tag messages as
     comments by default: create the tag with `git tag -a --cleanup=whitespace
     -F notes.md <tag>`.
   - Push one tag at a time: GitHub starts no workflow when more than three
     tags are pushed at once.

The `// Version:` comment in `awh.php` is not tied to the tags (it read
`20260828` in the 2026-09-27 release); ask before bumping it.
