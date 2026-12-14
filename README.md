# FBLC WordPress code

`themes/` and `plugins/` map to the staging site's `wp-content/themes/` and
`wp-content/plugins/`. The repository currently includes Tower and Tower Child;
add plugin files under `plugins/` as needed.

## Staging deployment setup

In GitHub, open **Settings → Environments → staging** and add the following
environment secrets (repository Actions secrets also work):

| Secret | Value |
| --- | --- |
| `WPE_SFTP_HOST` | Staging SFTP hostname, e.g. `yourstage.sftp.wpengine.com` (no protocol prefix) |
| `WPE_SFTP_USERNAME` | SFTP username created for the staging environment |
| `WPE_SFTP_PASSWORD` | That user's SFTP password |
| `WPE_WP_CONTENT_PATH` | Absolute SFTP-visible path to staging's `wp-content`, usually `/wp-content`; confirm in your SFTP client |

Use credentials for **staging**. The workflow uses WP Engine's SFTP port `2222`.
See [WP Engine SFTP documentation](https://wpengine.com/support/sftp/).

To confirm the content path, connect to staging with an SFTP client, open
`wp-content`, and copy the remote directory path shown by the client. For an
SFTP user with the default root access, this is normally `/wp-content`.
In the WP Engine portal, check **staging → Users and SFTP → SFTP users**
for any configured directory restriction; the account must access both themes
and plugins.

Host keys are accepted automatically; no known-hosts secret is required.
The connection is encrypted, but the server's identity is not verified against
an independently trusted key.

After adding secrets, open **Actions → Deploy WP Engine staging → Run workflow**
on `main`. Subsequent pushes to `main` that change themes, plugins, or deployment
code trigger a deployment automatically. Missing secrets fail with their names.

Every deployment uploads all Git-tracked files inside `themes/` and `plugins/`,
including nested files, except `.gitkeep`. Files with matching paths are
overwritten. Remote-only files are preserved: **deleting or renaming a file in Git
does not remove its old copy from staging**; remove obsolete files through SFTP.
An empty plugins directory does not remove installed plugins. WordPress core,
uploads, database content, and repository tooling are not deployed.

Uploads are sequential and not an atomic release; a failed run may leave some
files updated. Fix the failure and rerun the workflow. Deployments are serialized
to avoid overlapping uploads. Take a WP Engine backup before significant changes.
