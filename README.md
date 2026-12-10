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
- Repository secrets (Settings > Secrets and variables > Actions): SG_SSH_KEY (the github-deploy private key from SiteGround SSH Keys Manager) and SG_SSH_PASSPHRASE (its generated password). Nobody can read these back once saved.
- The SSH host, user and port are not secret and sit at the top of each workflow file.
- Staging: the SiteGround staging copy is https://staging2.markersandminions.com (made Dec 10, 2026). Its wp-content/mu-plugins/mm-staging-safety.php stops it emailing anyone, running scheduled jobs or firing WooCommerce webhooks. It is not in this repo and never goes to the live site. If staging is ever re-made from live, add that file again first.
- Staging is a copy of the live database, so Stripe and Kit keys are the live ones. Never place a real paid order there.
- Live: LIVE_ENABLED in deploy.yml stays "no" until Toluca okays live updates.
- To cut off access at any time, delete the github-deploy key in SiteGround SSH Keys Manager.

## Copying the live site into GitHub
Actions > "Copy live plugins into GitHub" > Run workflow. It only reads the server, and saves what it finds to the `live-copy` branch.
