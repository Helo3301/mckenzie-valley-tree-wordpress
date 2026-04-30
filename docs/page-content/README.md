# Page Content (canonical source)

These `.html` files are the canonical block-markup source for the ten WordPress pages on this site. Pages live in the WordPress database (named volume `mckenzie-tree_wp_data`), but the source-of-truth content is here so it can be re-imported on a fresh install or modified through normal source-control review.

## Files

| File | Page title | Slug | Parent |
|---|---|---|---|
| `page-home.html` | Home | `home` | — (front page) |
| `page-services.html` | Services | `services` | — |
| `page-about.html` | About | `about` | — |
| `page-emergency.html` | Emergency | `emergency` | — |
| `page-contact.html` | Contact | `contact` | — |
| `page-service-tree-removal.html` | Tree Removal | `tree-removal` | Services |
| `page-service-pruning.html` | Pruning | `pruning` | Services |
| `page-service-hazardous-limb-removal.html` | Hazardous Limb Removal | `hazardous-limb-removal` | Services |
| `page-service-stump-grinding.html` | Stump Grinding | `stump-grinding` | Services |
| `page-service-storm-cleanup.html` | Storm Cleanup | `storm-cleanup` | Services |

## Recreating pages on a fresh install

```bash
# From the repo root, with the stack running:
docker compose exec -u www-data wordpress bash -c '
  curl -sL https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar -o /tmp/wp
  chmod +x /tmp/wp
'
for f in page-*.html create-pages.sh; do
  docker compose cp "docs/page-content/$f" "wordpress:/tmp/$f"
done
docker compose exec -u www-data wordpress bash /tmp/create-pages.sh
docker compose exec -u www-data wordpress /tmp/wp rewrite structure '/%postname%/' --hard
```

## Editing

After editing a page in the WordPress admin, export the new content back to the corresponding file here so source control stays the source of truth:

```bash
docker compose exec -u www-data wordpress /tmp/wp post get <ID> --field=post_content > docs/page-content/page-<slug>.html
```
