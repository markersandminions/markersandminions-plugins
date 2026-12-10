# Markers and Minions plugins

Private home for the code of the custom plugins on markersandminions.com.

## How updates work
1. A change is made here (by Claude, in a branch, then merged into `main`).
2. GitHub sends the changed plugin to the **staging** copy of the site by itself.
3. After it looks right on staging: **Actions > Deploy plugins > Run workflow > target: live**. That is the one click.
4. To undo: open the change in GitHub, click **Revert**, merge it. The older code goes back out the same way.
   Every upload also saves a zip of what was on the server before, in `~/plugin-backups` on SiteGround.

## Rules
- Do not edit plugin files in SiteGround File Manager or by uploading zips anymore. The next update would overwrite those edits.
- Additional CSS is a holding spot for quick fixes. Once a month, fold those fixes into the plugin's stylesheet here and clear them out of Additional CSS.

## Folders
`plugins/<folder name exactly as on the site>/` for each plugin, e.g. `plugins/mm-member-downloads/`.

## Settings this needs
- Repository secrets (Settings > Secrets and variables > Actions): SG_SSH_KEY (the github-deploy private key from SiteGround SSH Keys Manager) and SG_SSH_PASSPHRASE (its password). Nobody can read these back once saved.
- Variables (not secret): SG_SSH_HOST, SG_SSH_USER, SG_SSH_PORT (SiteGround uses 18765), set for the repo.
- Per environment (Settings > Environments, `staging` and `live`): SG_SITE_ROOT (the folder that holds wp-content) and SG_SITE_URL.
- The `live` environment should require approval, so nothing reaches the live site without a click.
- To cut off access at any time, delete the github-deploy key in SiteGround SSH Keys Manager.

## Copying the live site into GitHub
Actions > "Copy live plugins into GitHub" > Run workflow. It only reads the server, and saves what it finds to the `live-copy` branch.
