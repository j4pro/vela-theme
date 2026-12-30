<p align="center">
  <img src="docs/images/banner.svg" alt="Vela — a crisp WooCommerce storefront theme" width="100%" />
</p>

<h2 align="center">A fast, accessible WooCommerce theme with a slide-over cart, a single-page checkout and storefront polish in every corner.</h2>

<p align="center">
  <img alt="WordPress 6.5+" src="https://img.shields.io/badge/WordPress-6.5%2B-21759B?style=for-the-badge&logo=wordpress&logoColor=white" />
  <img alt="WooCommerce 8.5+" src="https://img.shields.io/badge/WooCommerce-8.5%2B-96588A?style=for-the-badge&logo=woocommerce&logoColor=white" />
  <img alt="PHP 8.0+" src="https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img alt="Tailwind CSS 3.4" src="https://img.shields.io/badge/Tailwind_CSS-3.4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" />
  <img alt="esbuild" src="https://img.shields.io/badge/esbuild-0.24-FFCF00?style=for-the-badge&logo=esbuild&logoColor=black" />
  <img alt="WCAG 2.2 AA" src="https://img.shields.io/badge/WCAG_2.2-AA-1F6FEB?style=for-the-badge" />
  <img alt="English · Français · Deutsch · Español" src="https://img.shields.io/badge/EN_·_FR_·_DE_·_ES-translated-0037B0?style=for-the-badge" />
  <a href="LICENSE"><img alt="GPL-2.0-or-later" src="https://img.shields.io/badge/License-GPL--2.0--or--later-FD651E?style=for-the-badge" /></a>
</p>

<p align="center">
  <a href="https://github.com/j4pro/vela-theme/actions/workflows/release.yml"><img alt="Release workflow" src="https://img.shields.io/github/actions/workflow/status/j4pro/vela-theme/release.yml?branch=main&style=flat-square&label=release" /></a>
  <a href="https://github.com/j4pro/vela-theme/releases/latest"><img alt="Latest release" src="https://img.shields.io/github/v/release/j4pro/vela-theme?style=flat-square&color=0037B0" /></a>
  <a href="https://www.conventionalcommits.org"><img alt="Conventional Commits" src="https://img.shields.io/badge/commits-conventional-FE5196?style=flat-square&logo=conventionalcommits&logoColor=white" /></a>
</p>

<h3 align="center">
  <a href="#-quick-start">Quick start</a> · <a href="#-features">Features</a> · <a href="#-screenshots">Screenshots</a> · <a href="#-customising">Customising</a> · <a href="#-architecture">Architecture</a> · <a href="#%EF%B8%8F-development">Development</a>
</h3>

<br />

<img src="docs/images/home.webp" alt="The Vela storefront home page: hero, deals, store promises and departments" width="100%" />

---

## ✨ Features

<table>
<tr>
<td width="50%" valign="top">

### 🛍️ A storefront that sells

A home page made of reusable sections: hero slider, flash deals, departments, trending products, reviews, FAQ and store promises. Editorial product cards show sale badges, ratings and a wishlist heart. Each product page has a gallery, specs, highlights, "what's in the box" and pairings.

</td>
<td width="50%" valign="top">

### 🛒 Slide-over cart drawer

Add to cart without leaving the page. The drawer shows a **free-shipping progress bar**, quantity steppers, one-tap "pairs with" upsells and the estimated total. It's a real dialog: focus is trapped inside and <kbd>Esc</kbd> closes it.

</td>
</tr>
<tr>
<td valign="top">

### 💳 Single-page cart & checkout

Cart, shipping and payment in three numbered steps on one page. Express wallets sit inside the payment step. **Place Order stays locked** until every required field is filled and the terms are accepted, and a hint names what's still missing. The button label follows the payment method: *Pay $135.00*, *Confirm Order* or *Place Order*.

</td>
<td valign="top">

### 👤 Accounts that feel finished

A split-screen sign-in/sign-up with accessible tabs and a show-password toggle. The account dashboard has order history with live status, *Buy again*, saved items, addresses and preferences. Even WooCommerce's "verify your email" screen is styled.

</td>
</tr>
<tr>
<td valign="top">

### 🔎 Smart search, 🌍 currencies & languages

With **[Vela Store Setup](https://github.com/j4pro/vela-store-setup)** active, you get:
- a search combobox with live suggestions that copes with typos and price phrases;
- a **currency switcher** in the header and a **language switcher** in the footer;
- `hreflang` links so search engines index every language.

French, German and Spanish translations ship with the theme.

</td>
<td valign="top">

### ♿ Accessible by default

Built on WCAG 2.2 AA patterns:
- skip link and visible focus rings;
- focus-trapped dialogs, ARIA tabs and an ARIA combobox;
- live announcements when the cart changes;
- `prefers-reduced-motion` support;
- a hero slider that never rotates on its own.

</td>
</tr>
<tr>
<td valign="top">

### ⚡ Fast on every device

Tailwind compiled and purged into a single stylesheet, plus **one deferred script**. No select2 and no WooCommerce default CSS. Fonts are self-hosted, preloaded WOFF2; icons come from one SVG sprite; the LCP image gets `fetchpriority="high"`. Every layout is mobile-first.

</td>
<td valign="top">

### 📈 SEO built in

Meta descriptions, Open Graph and Twitter cards, and canonical URLs. JSON-LD for Organization, WebSite/SearchAction and FAQ; WooCommerce adds Product and Breadcrumb. Cart, checkout, account and filtered views get `noindex`. The theme's own SEO output turns off when **Yoast, Rank Math, AIOSEO, SEOPress or The SEO Framework** is active.

</td>
</tr>
</table>

## 📸 Screenshots

<table>
<tr>
<td width="50%"><img src="docs/images/shop.webp" alt="Product catalog with filters" /><p align="center"><sub><b>Catalog</b>: department chips, price bands and filters</sub></p></td>
<td width="50%"><img src="docs/images/product.webp" alt="Product page" /><p align="center"><sub><b>Product</b>: gallery, price, stock and delivery promise</sub></p></td>
</tr>
<tr>
<td width="50%"><img src="docs/images/cart-drawer.webp" alt="Slide-over cart drawer" /><p align="center"><sub><b>Cart drawer</b>: free-shipping progress and pairings</sub></p></td>
<td width="50%"><img src="docs/images/checkout.webp" alt="Single-page cart and checkout" /><p align="center"><sub><b>Cart & checkout</b>: one page, three steps, a locked button until ready</sub></p></td>
</tr>
<tr>
<td width="50%"><img src="docs/images/order-confirmation.webp" alt="Order confirmation" /><p align="center"><sub><b>Order confirmation</b>: status timeline and receipt</sub></p></td>
<td width="50%"><img src="docs/images/search.webp" alt="Live search suggestions" /><p align="center"><sub><b>Smart search</b>: "wireles under 200" still finds it</sub></p></td>
</tr>
<tr>
<td width="50%"><img src="docs/images/sign-in.webp" alt="Split-screen sign-in" /><p align="center"><sub><b>Sign in & sign up</b>: split-screen with accessible tabs</sub></p></td>
<td width="50%"><img src="docs/images/account.webp" alt="Customer account" /><p align="center"><sub><b>My account</b>: orders, saved items and addresses</sub></p></td>
</tr>
<tr>
<td width="50%"><img src="docs/images/french-euro.webp" alt="The shop in French with prices in euros" /><p align="center"><sub><b>Français + EUR</b>: translated UI, converted prices, local number format</sub></p></td>
<td width="50%"><img src="docs/images/mobile.webp" alt="Mobile home, menu and product page" /><p align="center"><sub><b>Mobile</b>: home, menu with switchers, product</sub></p></td>
</tr>
</table>

## ⬇️ Download

Grab **`vela-X.Y.Z.zip`** from the **[latest release](https://github.com/j4pro/vela-theme/releases/latest)** and upload it under **Appearance → Themes → Add New → Upload Theme**. Every release also lists a `SHA256SUMS.txt` so you can check the download:

```bash
shasum -a 256 -c SHA256SUMS.txt
```

The zip contains a ready-to-use `vela/` folder with the compiled files only. Source, docs and tooling stay in the repo.

## 🚀 Quick start

**You need:** WordPress 6.5+, WooCommerce 8.5+ and PHP 8.0+. The theme has been tested up to WordPress 7.2 and WooCommerce 11.4.

```bash
cd wp-content/themes
git clone https://github.com/j4pro/vela-theme.git vela   # the folder must be named "vela"
wp theme activate vela
```

The compiled CSS and JS are committed, so the theme works straight from the clone. No build step is needed.

### ⚙️ Set up the whole store in one go

Pair the theme with **[Vela Store Setup](https://github.com/j4pro/vela-store-setup)**. It configures WooCommerce for this design: pages, shipping, taxes, payments, emails, menus and a demo catalog. It also powers the smart search, the currency and language switchers, wishlist, newsletter and bank-transfer receipts.

```bash
cd wp-content/plugins
git clone https://github.com/j4pro/vela-store-setup.git
wp plugin activate vela-store-setup
wp vela setup             # or WooCommerce → Store Setup → Run all steps
```

The theme also runs without the plugin. The parts the plugin powers, such as the switchers, are simply not shown.

<details>
<summary><b>Installable zip</b> (for Appearance → Themes → Add New → Upload)</summary>
<br />

```bash
git archive --format=zip --prefix=vela/ -o vela.zip HEAD
```

The archive leaves out the build sources, docs and tooling (see `.gitattributes`). It holds only what WordPress needs, inside a `vela/` folder.

</details>

## 🎨 Customising

**Appearance → Customize → Vela Storefront** holds the storefront copy and imagery. No code needed.

| Section            | What you can change                                         |
| ------------------ | ----------------------------------------------------------- |
| Announcement bar   | The sale message, code and link above the header            |
| Brand & footer     | Logo tagline, footer description and copyright line         |
| Store promises     | The four trust badges, product-page guarantees and shipping tab |
| Home: hero slider  | Up to three slides with title, text, button and image       |
| Home: sections     | Quick promo cards, section titles and the Bundle & Save banner |
| Home: FAQ          | Questions and answers (also output as FAQ JSON-LD)          |
| Sign-in screen     | The showcase panel beside the sign-in form                  |

**Menus:** `Primary navigation`, `Footer: Shop`, `Footer: Support` and `Footer: Legal`. **Logo:** Customize → Site Identity. Without a logo, the Vela mark and the site name are shown.

<details>
<summary><b>Filters for developers</b></summary>
<br />

| Filter                            | Use it to                                                                 |
| --------------------------------- | ------------------------------------------------------------------------- |
| `vela_single_page_checkout`       | Return `false` to keep a separate cart page                               |
| `vela_order_button_label`         | Change the Place Order label per gateway (`$label, $gateway_id`)          |
| `vela_free_shipping_threshold`    | Set the free-shipping amount shown in the cart drawer and announcement bar |
| `vela_shipping_rate_description`  | Add a delivery-time line under a shipping rate (`$desc, $rate`)           |
| `vela_price_band_unit`            | Change the catalog price bands (default `100`: under 100 / 100–200 / 200+) |
| `vela_show_buy_again`             | Hide *Buy again* on past orders (`$show, $order`)                         |
| `vela_layout`                     | Pick a view's layout: `default`, `focused` (checkout) or `auth` (sign-in)  |
| `vela_script_data`                | Add data or strings for the front-end script                              |

For deeper changes, use a child theme. Every WooCommerce template under `woocommerce/` can be overridden in the usual way.

</details>

## 🧱 Architecture

```mermaid
flowchart LR
  subgraph Theme["vela/"]
    T["Templates<br/>front-page · woocommerce/* · template-parts/*"] --> INC["inc/<br/>setup · assets · seo · woocommerce-*"]
    SRC["assets/src<br/>app.css · app.js"] -- "npm run build" --> DIST["assets/css/app.css<br/>assets/js/app.min.js"]
  end
  INC -- "hooks & templates" --> WC[("WooCommerce")]
  INC -.->|"optional: search, currencies,<br/>languages, wishlist"| VSS["Vela Store Setup<br/>plugin"]
  DIST --> B(["Browser"])
  T --> B
```

| Path                           | What lives there                                                                                     |
| ------------------------------ | ---------------------------------------------------------------------------------------------------- |
| `front-page.php`, `template-parts/home/` | The home page sections: hero, deals, categories, trending, reviews, FAQ, trust badges     |
| `template-parts/header/`, `footer/` | Header, announcement bar, search, mobile menu, footers, locale switchers                         |
| `woocommerce/`                 | Template overrides: catalog, product, cart, checkout, thank-you, account, sign-in                   |
| `inc/`                         | Theme setup, asset loading, SEO, Customizer and one module per WooCommerce area                     |
| `assets/src/`                  | Tailwind source (`app.css`), the front-end script (`app.js`) and the WooCommerce class safelist     |
| `assets/css`, `assets/js`      | Compiled, committed output                                                                          |
| `assets/fonts`, `assets/icons` | Self-hosted WOFF2 fonts and the SVG icon sprite                                                     |
| `languages/`                   | `vela.pot` plus `fr_FR`, `de_DE` and `es_ES` translations (`.po`, `.mo`, `.l10n.php`)               |

The design tokens (colours, type scale, radii, spacing) live in `tailwind.config.js` and come straight from the Vela design system.

## 🛠️ Development

```bash
npm install
npm run build        # Tailwind → assets/css/app.css, esbuild → assets/js/app.min.js
npm run watch:css    # rebuild CSS while you edit templates
```

Tailwind keeps only the classes it finds in the templates. Two safelist files keep the rest:

- `assets/src/wc-classes.txt`: classes WooCommerce adds at runtime;
- `assets/src/plugin-classes.txt`: classes used by [Vela Store Setup](https://github.com/j4pro/vela-store-setup)'s templates. After changing those templates, refresh it with `npm run sync:plugin-classes` (it reads `../../plugins/vela-store-setup`, or a path you pass after `--`).

CI rebuilds the assets from a clean checkout and fails if the committed CSS or JS differs, so always commit the output of `npm run build`.

<details>
<summary><b>Translations</b></summary>
<br />

Strings live in `bin/i18n/translations.py` (French, German, Spanish). After changing strings in the code or in that file:

```bash
bin/i18n/build.sh                                         # WP-CLI on your PATH
WP="docker compose run --rm -T wpcli wp" \
  WP_PATH=wp-content/themes/vela bin/i18n/build.sh       # WP-CLI in a container
```

This regenerates `languages/vela.pot`, writes the `.po` files and compiles the `.mo` and `.l10n.php` files.

</details>

## 🏷️ Releases & versioning

Releases are fully automatic ([`.github/workflows/release.yml`](.github/workflows/release.yml)). On every push to `main` the workflow:

1. runs CI ([`ci.yml`](.github/workflows/ci.yml)): PHP syntax on 8.0–8.4, a fresh `npm run build` that must match the committed CSS and JS, and a check of the installable zip;
2. reads the [Conventional Commit](https://www.conventionalcommits.org) messages since the last release and picks the next [semantic version](https://semver.org): `fix:`/`perf:` → patch, `feat:` → minor, `feat!:` / `BREAKING CHANGE` → major;
3. writes that version into `style.css`, `VELA_VERSION`, `package.json`, updates [`CHANGELOG.md`](CHANGELOG.md) with [git-cliff](https://git-cliff.org), commits `chore(release): vX.Y.Z` and tags `vX.Y.Z`;
4. publishes a GitHub release with the notes, **`vela-X.Y.Z.zip`** and `SHA256SUMS.txt`.

Pushes that only touch docs, CI or chores run the checks and skip the release. Pull requests and other branches run CI only. The first push releases the version already in the code (`1.0.0`).

> [!NOTE]
> The workflow pushes the release commit and tag with the built-in `GITHUB_TOKEN`. If `main` is protected, allow GitHub Actions to push to it (or add a ruleset bypass for it).

## 🤝 Contributing

Bug reports, ideas and pull requests are welcome. Write commit messages as [Conventional Commits](https://www.conventionalcommits.org) (`feat:`, `fix:`, `docs:` …), since they decide the next version. Please open an [issue](https://github.com/j4pro/vela-theme/issues) first for larger changes. Keep templates accessible (keyboard, screen reader, contrast) and run `npm run build` before committing.

## 📄 License

Released under the [GNU General Public License v2 or later](LICENSE), like WordPress itself.

The bundled fonts, [Alata](https://fonts.google.com/specimen/Alata), [Instrument Sans](https://fonts.google.com/specimen/Instrument+Sans) and [Red Hat Mono](https://fonts.google.com/specimen/Red+Hat+Mono), are licensed under the SIL Open Font License 1.1.

## 👋 Author

<table>
<tr>
<td>
<b>Junaid Javed</b>: design & development<br />
<a href="https://github.com/j4pro"><img alt="GitHub" src="https://img.shields.io/badge/GitHub-j4pro-181717?logo=github&logoColor=white" /></a>
<a href="mailto:jj123dev@gmail.com"><img alt="Email" src="https://img.shields.io/badge/Email-jj123dev%40gmail.com-EA4335?logo=gmail&logoColor=white" /></a>
</td>
</tr>
</table>

<div align="center">
<sub>If Vela makes your store look good, a ⭐ on the repo is the nicest thank-you.</sub>
</div>
