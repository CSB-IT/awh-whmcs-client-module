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
| `additionaldomainfields.inc.php` | Extra per-TLD registration fields (.hu, .ro, .uk, ...). |
| `hooks.php`, `hooks/mod_clientarea.php` | Client-area hooks (`ClientAreaFooterOutput`, `ClientAreaPageDomains`, `ClientAreaDomainDetailsOutput`). |
| `huregcontract.tpl` | .hu registration contract, rendered to PDF by `awh_huregcontract()`. |
| `epp.tpl`, `notifications.tpl`, `templates/` | Client-area pages for the custom buttons (EPP code, registry notifications, domain contacts). |
| `assets/` | JS/CSS for the client-area pages. |
| `lang/` | `english`, `german`, `hungarian` strings; keep all three in sync. |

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
- Older commit messages are in Hungarian, newer ones in English; write new
  ones in English.

## GitLab project

- Project: `csbitbt/whmcs/awh-whmcs-client-module` on gitlab.com (id
  `64644336`), in the subgroup `csbitbt/whmcs` (id `146515948`). It was moved
  from `charlie_hun/...` and then from `csbitbt/awh-whmcs-client-module`; the
  old paths only work as redirects.
- Only `main` exists. Releases are tags named by date (`YYYY-MM-DD`), and the
  annotated tag message becomes the release notes.
- `glab` is logged in as the project owner and is the way to inspect or change
  project settings.

### Visibility: private source, public releases

The source must stay private while releases, release notes and the release
package are public. This is done with per-feature access levels:

| Setting | Value |
| --- | --- |
| Groups `csbitbt` and `csbitbt/whmcs` | Public (a project cannot be more visible than its groups) |
| Project visibility | Public |
| Repository, merge requests, CI/CD | Only project members |
| Releases | Everyone with access |
| Package registry | Enabled, public download |
| Issues, wiki, snippets, pages, container registry | Disabled |

Consequences:

- GitLab's auto-generated "Source code" archives are hidden from non-members,
  so a release is only downloadable through an explicit asset link.
- Anything written into a tag message is published. Don't put internal
  details in release notes.
- Don't loosen the repository, merge request or CI/CD access levels, and
  don't link release assets to job artifacts (pipelines are private, the link
  would be dead for the public).

To verify, request the API without a token: `/projects/64644336/releases`
should return 200, `/projects/64644336/repository/tree` and `/pipelines` 403.

## Release pipeline (`.gitlab-ci.yml`)

Runs on tag pipelines only (besides the SAST template in the `test` stage):

1. `package_job` builds `awh-whmcs-module-<tag>.zip` with `git archive
   --prefix=awh/` and uploads it to the generic package registry as package
   `awh-whmcs-module`, version `<tag>`.
2. `release_job` creates the release with `release-cli` and links the zip as
   an asset with the fixed path `/awh-whmcs-module.zip`.

Public download URLs:

- Per release: `https://gitlab.com/csbitbt/whmcs/awh-whmcs-client-module/-/releases/<tag>/downloads/awh-whmcs-module.zip`
- Newest: `https://gitlab.com/csbitbt/whmcs/awh-whmcs-client-module/-/releases/permalink/latest/downloads/awh-whmcs-module.zip`

Rules for the package:

- It must never contain `.claude/`, any `.git*` file or folder
  (`.gitlab-ci.yml`, `.gitignore`, `.github/`, ...) or `.DS_Store`. These are
  excluded by the pathspecs on the `git archive` line; a new repo-only file or
  folder has to be added there.
- `release_job` calls `release-cli` directly instead of using the `release:`
  keyword, because the keyword inlines `$CI_COMMIT_TAG_MESSAGE` into a
  generated shell script and a quote or backtick in the tag message breaks it.

History: the releases 2025-01-06 to 2026-09-27 predate `package_job`; their
zips were built from the tags and uploaded by hand on 2026-10-10. The tag
2022-09-22 has no release.

## Making a release

1. Commit and push to `main`.
2. Create an annotated tag named with today's date, with the release notes as
   the message, and push it. The pipeline does the rest.

The `// Version:` comment in `awh.php` is not tied to the tags (it read
`20260828` in the 2026-09-27 release); ask before bumping it.
