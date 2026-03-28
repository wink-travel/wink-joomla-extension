# Wink Travel Joomla Extension

Integrates [Wink Travel](https://wink.travel) web components (`https://elements.wink.travel`) into any Joomla 4 or Joomla 5 site.

## What is included

| Extension | Type | Purpose |
|-----------|------|---------|
| `plg_system_wink` | System plugin | Loads the Wink CDN scripts/styles in every page `<head>` and optionally injects `<wink-app-loader>` before `</body>`. |
| `plg_content_wink` | Content plugin | Replaces shortcode-style tags in article content with Wink web component HTML. |
| `com_wink` | Administrator component | Settings page for Client ID, Client Secret, and environment selection. |

---

## Requirements

| Requirement | Minimum |
|-------------|---------|
| PHP | 8.1 |
| Joomla | 4.0 |
| Composer (dev) | 2.x |
| PHPUnit (dev) | 11.x |

---

## Developer setup

### 1. Clone the repository

```bash
git clone https://github.com/wink-travel/wink-joomla-extension.git
cd wink-joomla-extension
```

### 2. Install PHP dependencies

```bash
composer install
```

### 3. Local Joomla installation

The quickest way to run a local Joomla site for manual testing is with Docker:

```bash
# Start a Joomla + MySQL stack
docker run --name mysql-wink \
  -e MYSQL_ROOT_PASSWORD=root \
  -e MYSQL_DATABASE=joomla \
  -d mysql:8

docker run --name joomla-wink \
  --link mysql-wink:mysql \
  -p 8080:80 \
  -e JOOMLA_DB_HOST=mysql \
  -e JOOMLA_DB_USER=root \
  -e JOOMLA_DB_PASSWORD=root \
  -e JOOMLA_DB_NAME=joomla \
  -d joomla:5
```

Then open `http://localhost:8080` and complete the Joomla installation wizard.

Alternatively, use [Laragon](https://laragon.org/) (Windows), [DDEV](https://ddev.readthedocs.io/) or [Lando](https://lando.dev/) (cross-platform) for a fuller local stack.

---

## Building the installable ZIP

```bash
./build.sh [version]
# Example:
./build.sh 1.0.0
```

Output:
```
dist/
  pkg_wink-1.0.0.zip       ← install this via Joomla Extension Manager
  plg_system_wink.zip      ← individual install if needed
  plg_content_wink.zip     ← individual install if needed
  com_wink.zip             ← individual install if needed
```

---

## Installation

1. Build the package ZIP (see above) or download a pre-built release.
2. Log in to your Joomla Administrator (`/administrator`).
3. Navigate to **Extensions → Manage → Install**.
4. Upload `pkg_wink-<version>.zip` using the **Upload Package File** tab.
5. Click **Upload & Install**.

The installation script automatically enables both plugins after installation.

---

## Configuration

### Admin component — API credentials

1. Go to **Components → Wink Travel**.
2. Enter your **Client ID** and **Client Secret** (obtain these from [Wink Studio](https://studio.wink.travel)).
3. Select the **Environment** (`Production` or `Staging`).
4. Click **Save**.

### System plugin — CDN and app loader

1. Go to **Extensions → Plugins** and search for `Wink Travel - System`.
2. Confirm the plugin is **Enabled**.
3. Set the same **Environment** and **Client ID** as in the component.
4. Toggle **Inject App Loader** and **Load Wink Stylesheet** as required.
5. Save the plugin settings.

### Content plugin — shortcode processing

1. Go to **Extensions → Plugins** and search for `Wink Travel - Content`.
2. Confirm the plugin is **Enabled**.
3. No additional configuration is needed — shortcodes in article content are processed automatically.

---

## Shortcode reference

Insert shortcodes anywhere in Joomla article content (HTML or editor views).

| Shortcode | Rendered element |
|-----------|-----------------|
| `{wink-content layout="HOTEL" id="abc123"}` | `<wink-content-loader layout="HOTEL" id="abc123"></wink-content-loader>` |
| `{wink-lookup}` | `<wink-lookup></wink-lookup>` |
| `{wink-search}` | `<wink-search-button></wink-search-button>` |
| `{wink-account}` | `<wink-account-button></wink-account-button>` |
| `{wink-itinerary}` | `<wink-itinerary-button></wink-itinerary-button>` |
| `{wink-cart}` | `<wink-shopping-cart-button></wink-shopping-cart-button>` |

**`layout` values for `{wink-content}`** — examples include `HOTEL`, `VILLA`, `RESTAURANT`, `ACTIVITY`. Refer to the [Wink Travel web components documentation](https://docs.wink.travel) for the full list.

---

## Running tests

```bash
# All suites
composer test

# Unit tests only
composer test:unit

# Integration tests only
composer test:integration

# Generate HTML coverage report (requires Xdebug or PCOV)
composer test:coverage
```

Test results appear in the terminal. Coverage HTML is written to `coverage/`.

---

## Project structure

```
.
├── build.sh                              Build/package script
├── composer.json
├── phpunit.xml
│
├── packages/
│   └── pkg_wink/
│       ├── pkg_wink.xml                  Package manifest
│       ├── pkg_wink.php                  Package install script
│       └── language/en-GB/
│           └── pkg_wink.ini
│
├── plugins/
│   ├── system/wink/
│   │   ├── wink.xml                      System plugin manifest
│   │   ├── wink.php                      Entry point
│   │   ├── src/Extension/Wink.php        Plugin implementation
│   │   └── language/en-GB/
│   │       ├── plg_system_wink.ini
│   │       └── plg_system_wink.sys.ini
│   └── content/wink/
│       ├── wink.xml                      Content plugin manifest
│       ├── wink.php                      Entry point
│       ├── src/Extension/Wink.php        Plugin implementation
│       └── language/en-GB/
│           ├── plg_content_wink.ini
│           └── plg_content_wink.sys.ini
│
├── components/com_wink/
│   └── administrator/components/com_wink/
│       ├── wink.xml                      Component manifest
│       ├── wink.php                      Entry point
│       ├── forms/config.xml              Admin form definition
│       ├── src/
│       │   ├── Controller/
│       │   │   ├── DisplayController.php
│       │   │   └── ConfigController.php
│       │   ├── Model/
│       │   │   └── ConfigModel.php
│       │   └── View/Config/
│       │       └── HtmlView.php
│       ├── tmpl/config/
│       │   └── default.php               Config view template
│       └── language/en-GB/
│           ├── com_wink.ini
│           └── com_wink.sys.ini
│
└── tests/
    ├── Unit/
    │   ├── ContentPluginTest.php
    │   └── SystemPluginTest.php
    └── Integration/
        └── ComponentTest.php
```

---

## Packaging and submitting to the Joomla Extensions Directory (JED)

### 1. Prepare your extension listing

- Create an account at [https://extensions.joomla.org](https://extensions.joomla.org).
- Click **Submit Extension** and fill in the listing details:
  - Name, description, category (`Vertical Markets → Travel & Tourism` or `Integration`).
  - Screenshots of the admin configuration page and a front-end example.
  - Link to your GitHub repository or documentation.

### 2. Versioning

- Follow [Semantic Versioning](https://semver.org/): `MAJOR.MINOR.PATCH`.
- Update the `<version>` tag in all four manifests (`pkg_wink.xml`, `wink.xml` × 2, `wink.xml` for the component) before each release.
- Tag the release in Git:

```bash
git tag -a v1.0.0 -m "Release v1.0.0"
git push origin v1.0.0
```

### 3. Build and validate

```bash
./build.sh 1.0.0
```

Install the resulting `dist/pkg_wink-1.0.0.zip` on a clean Joomla 4 **and** Joomla 5 installation to verify compatibility before submitting.

### 4. JED submission checklist

- [ ] All language strings are defined in `.ini` files (no hardcoded English text).
- [ ] No GPL-incompatible libraries are bundled.
- [ ] Extension uninstalls cleanly without leaving orphaned database rows.
- [ ] README includes clear installation and configuration instructions.
- [ ] A publicly accessible demo URL is provided (recommended).
- [ ] Version in all manifest files matches the release tag.

### 5. Upload to JED

Upload the `pkg_wink-<version>.zip` file in the JED submission form. JED reviewers will install and test the package on their own Joomla instances.

---

## CDN URLs

| Environment | Base URL |
|-------------|----------|
| Production  | `https://elements.wink.travel` |
| Staging     | `https://staging-elements.wink.travel` |

Scripts loaded per page:

| File | Purpose |
|------|---------|
| `<base>/wink-elements.esm.js` | ES module build (modern browsers) |
| `<base>/wink-elements.js` | Legacy build (`nomodule`, deferred) |
| `<base>/wink-elements.css` | Stylesheet (optional, toggle in system plugin) |

---

## License

GNU General Public License version 2 or later.
See [https://www.gnu.org/licenses/gpl-2.0.html](https://www.gnu.org/licenses/gpl-2.0.html).
