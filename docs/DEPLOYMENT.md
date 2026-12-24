# Deployment

Only two folders are deployed: `wp-content/plugins/devsign-core` and `wp-content/themes/devsign`.
WordPress itself, `wp-config.php`, the database and `wp-content/uploads` are never changed.

## Option A: upload ZIP files

1. Open the release on GitHub and download `devsign-core.zip` and `devsign.zip`.
2. Back up the site.
3. Upload the plugin under Plugins > Add New > Upload, then the theme under Appearance > Themes > Add New > Upload.
4. Clear the site cache.

## Option B: deploy from GitHub over SSH

### One-time setup

In GitHub, open Settings > Environments and create `staging` and `production`. For `production`, add a required reviewer. Add these secrets to each environment:

| Secret | Value |
| --- | --- |
| `SSH_HOST` | Server address |
| `SSH_PORT` | SSH port |
| `SSH_USER` | SSH user |
| `SSH_KEY` | Private key made only for deployment |
| `SSH_KNOWN_HOSTS` | Output of `ssh-keyscan -p PORT HOST`, compared with the fingerprint your host shows |
| `WP_PATH` | Full path of the WordPress folder, without a slash at the end |

The server needs `rsync`.

### Each deployment

1. Back up the site.
2. Actions > Deploy > Run workflow. Choose the environment and enter the tag.
3. Leave "Only list what would change" on, run it, and read the list.
4. Run it again with that option off.
5. Clear the site cache and check the site.

Files inside the two folders that are not in the repository are deleted on the server, so never edit them there.

### Going back

Run the same workflow with the previous tag.

## First launch

Code alone does not carry the content. Pages, services, menus and Site Settings are in the database, and images are in `wp-content/uploads`. Move both with a migration tool, then activate Devsign Core first and the Devsign theme second. Test on staging before production.
