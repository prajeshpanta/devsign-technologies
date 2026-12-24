# Devsign Technologies Website

Custom WordPress theme and plugin for [devsigntechnologies.com](https://devsigntechnologies.com/).

## Structure

```
.github/workflows/   Checks, releases and deployment
bin/                 check.sh and build.sh, used by the workflows
docs/                Deployment guide
wp-content/
  plugins/devsign-core/   Content types, Site Settings, contact form leads
  themes/devsign/         Design and page templates
```

WordPress core, uploads, the database and `wp-config.php` are not in this repository.

## Requirements

- WordPress 6.4 or newer
- PHP 7.4 or newer

## Local setup

1. Copy both folders into the same paths of a local WordPress site.
2. Activate the Devsign Core plugin, then the Devsign theme.

## Working on the site

1. Create a branch from `main`, for example `fix/contact-form`.
2. Commit and push. The checks run by themselves. Then open a pull request.
3. Merge when they pass.

Run the same checks locally with `bash bin/check.sh`.

## Releasing

1. Raise `Version` in `wp-content/themes/devsign/style.css`. If the plugin changed, raise its header version and `DEVSIGN_CORE_VERSION` too.
2. Update `CHANGELOG.md` and merge to `main`.
3. Push a tag with the theme version:

   ```
   git tag -a v2.0.1 -m "Short description"
   git push origin v2.0.1
   ```

GitHub then creates a release with `devsign-core.zip` and `devsign.zip`. To put it online, see [docs/DEPLOYMENT.md](docs/DEPLOYMENT.md).
