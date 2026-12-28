# La Pyme ERP for WordPress

The official [La Pyme](https://www.lapyme.com.ar) plugin for WooCommerce stores,
published on WordPress.org as **La Pyme ERP** (`la-pyme-erp`).

It adds a **La Pyme** page under the WooCommerce menu. Its button opens
`https://app.lapyme.com.ar/auth/woocommerce-connect?store_url=…`, where the
merchant connects the store. Orders, stock and prices sync through the
WooCommerce REST API, so the plugin has no sync code, stores nothing and makes
no HTTP requests.

## Name and language

WordPress.org rejects a name or slug that contains "woocommerce" unless it ends
in "for", "with" or "and WooCommerce", so the name does not include it. The slug
cannot change after approval.

- `readme.txt` is in English because
  [WordPress.org requires it](https://make.wordpress.org/plugins/2025/07/28/requiring-the-readme-to-be-written-in-english/).
  `translations/readme-es_AR.txt` has the Spanish text to load in
  translate.wordpress.org after approval. Change both together.
- The interface text is in Argentine Spanish.
- Never say that the plugin or La Pyme guarantees fiscal or ARCA compliance.
  WordPress.org prohibits those claims.

## Files

| Path | Purpose |
| --- | --- |
| `la-pyme-erp.php` | The whole plugin |
| `readme.txt` | The WordPress.org listing |
| `.wordpress-org/` | Icon, banner and screenshots of the listing. They are not in the zip |
| `bin/build.sh` | Builds `build/la-pyme-erp.zip` with only the files that ship |
| `tests/smoke.php` | Checks the plugin on a real WordPress |

## Checks

CI runs on every pull request: it builds the zip, runs
[Plugin Check](https://wordpress.org/plugins/plugin-check/), runs the smoke test
with and without WooCommerce, and attaches `la-pyme-erp.zip` to the run. In a
WordPress with WP-CLI, WooCommerce and the plugin active:

```bash
wp eval-file tests/smoke.php
wp --skip-plugins=woocommerce eval-file tests/smoke.php
```

## Submit the first version

Submit it after `/auth/woocommerce-connect` is deployed in La Pyme: the reviewers
press the button.

Download `la-pyme-erp.zip` from the latest CI run on `main` and upload it at
[wordpress.org/plugins/developers/add](https://wordpress.org/plugins/developers/add/)
with the `lapyme` account. After approval, save the WordPress.org username and
SVN password as the repository secrets `SVN_USERNAME` and `SVN_PASSWORD`
(**Settings > Secrets and variables > Actions**). Then create the `1.0.0` release
(step 3 below): WordPress.org does not publish the zip you uploaded.

## Publish a version

No local machine is needed.

1. In a pull request, set the new version in `Version` (`la-pyme-erp.php`) and
   `Stable tag` (`readme.txt`), and add its changelog entry. Update
   `Tested up to` and `WC tested up to` when they are behind.
2. Merge it.
3. In GitHub, go to **Releases > Draft a new release**, create a tag with the
   version (`1.0.1`, without `v`) on `main`, and publish the release.

The tag starts the `Release` workflow. It repeats the CI checks, fails if the tag
does not match the versions in the files, and commits the plugin and the listing
images to the WordPress.org SVN.
