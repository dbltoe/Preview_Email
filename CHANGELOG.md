# Changelog

All notable changes to this project are recorded here. This project follows
[Semantic Versioning](https://semver.org/).

## [3.0.9] — 2026-12-27

### Fixed

- **The gift certificate previews showed `%TEXT_GV_NAME%` instead of the
  gift-certificate name.** The Gift Certificate Mailing, its store copy, and the
  Released From the Queue previews printed the literal `%TEXT_GV_NAME%`
  placeholder. Zen Cart expands that token to your gift-certificate name (set by
  `TEXT_GV_NAME`, "Gift Certificate" by default) as it loads a language file; the
  preview's own language loader did not, so the token survived and `sprintf`
  collapsed the `%%` to a single `%`. The loader now performs the same expansion,
  so these previews read the way the sent email does. Reported by Scott C. Wilson.

Upgrading: put the v3.0.9 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager.

## [3.0.8] — 2026-12-27

### Fixed

- **The Welcome (New Account) preview showed placeholder text instead of the
  store's real welcome message.** Zen Cart 2.0.0 moved the welcome email's
  wording -- the welcome line, the account-benefits list and the contact line
  -- out of the create-account page language file and into a module language
  file the admin does not load, so on 2.x and 3.0 the preview fell back to a
  bare "Welcome" and "Welcome to our store." It now loads that module language
  file, so the preview shows the store's real welcome text. Reported by
  Scott C. Wilson.
- **The Gift Certificate Sent by a Customer preview errored on PHP 8.** That
  email's language file builds its heading from `GV_FAQ`, a constant only the
  storefront defines and the admin never loads, so opening the preview hit an
  undefined constant, which is a fatal error on PHP 8. The constant is now set
  from the store's gift-certificate name before the language file loads, the
  same way core builds it. Reported by Scott C. Wilson.

Upgrading: put the v3.0.8 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager.

## [3.0.7] — 2026-12-22

### Fixed

- **Send Test on the Order Confirmation row ran past the right edge of the
  page.** That row has a fourth button, HTML (Exact), and the buttons were
  set never to wrap. They now wrap onto a second line inside their column.
  Thanks to oldngrey for the report.

Upgrading: put the v3.0.7 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager.

## [3.0.6] — 2026-12-20

### Changed

- Tested on Zen Cart 2.0.2, 2.1.1 and 2.2.3, which are now in the manifest's list of supported versions.
- No other changes.

Upgrading: put the v3.0.6 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager.

## [3.0.5] — 2026-12-02

### Changed

- **readme.html is replaced by README.md.** The ReadMe button in Plugin
  Manager opens it inside the admin, for superusers only, in its own window
  (`index.php?cmd=preview_email_readme`); it is no longer a public file under
  `zc_plugins/`. The same README.md is at the root of the download.
- Nothing changes on the Tools > Preview Email page or in the emails it shows.
- The guide has a Donations section.
- The author is listed as myZenCartZone.com (dbltoe).

Upgrading: put the v3.0.5 folder beside the old one and click **Upgrade** in
Admin > Modules > Plugin Manager.

## [3.0.4] — 2026-10-06

### Added

- **Exact send-path preview of the Order Confirmation (opt-in).** A new "HTML
  (Exact)" button on the Order Confirmation row renders the email by running the
  store's own `order::send_order_email()` for a recent order and capturing exactly
  what it would send — no email is sent. It reflects any customization in that
  code; its product rows come from the store's own
  `order::buildProductOrderedEmailStrings()` where core provides it (the method
  proposed in zencart/zencart#8015), and from the stock layout otherwise. Because
  it runs the live send path it also fires the order-email notifier events, so any
  other plugin listening on those runs during the preview — which is why it is a
  separate, explicit button rather than the default. The standard preview, and
  every other email, are unchanged.

### Fixed

- **Previews could be addressed to One Page Checkout's guest placeholder.** On a
  store running One Page Checkout, the sample customer was drawn from the newest
  customers, a pool that includes OPC's guest placeholder ("Guest Customer,
  \*\*do not remove\*\*", which has no email address). When it was picked, the
  preview read `To: Guest Customer, **do not remove** <>` with a blank address in
  the body. The sample customer now skips any customer with a blank email address
  and, when `CHECKOUT_ONE_GUEST_CUSTOMER_ID` is set, the placeholder itself; a
  store with no one else still gets the invented Sample Customer. The Recover Cart
  Sales reminders, which take their customer from a saved cart, apply the same
  rule. Order previews were never affected, since they read the customer's name
  and address from the order.

## [3.0.3] — 2026-09-30

### Added

- **Order Confirmation preview reflects a customized `order.php`.** When a store has
  changed how `includes/classes/order.php` builds the confirmation email — say a
  wholesale store that leads each line with the model/SKU — the preview now renders
  the product and totals rows from the store's own `order.php` rather than the stock
  layout, so what you see matches what the store sends. A stock store is unaffected
  and stays on the standard layout; a store whose `order.php` differs has its own
  layout shown instead, with a hard fallback to the standard layout if that cannot
  be produced. Raised by Scott C. Wilson.

### Known Limitation

- **The customized-`order.php` rendering does not catch every customization.**
  The reader follows a straightforward change to the product and totals rows, but
  a store that builds those rows in a shape it cannot follow falls back to the
  stock-faithful layout — so for some customizations the preview shows the stock
  rows rather than the store's own. It fails safe, never showing something the
  customer would not receive, but it can quietly under-report a customization, so
  treat a stock-looking preview on a customized store as "could not read your
  change," not "your change is wrong." The durable fix is to have the preview call
  the store's own code directly instead of reading it — a proposed core change,
  zencart/zencart#8015 — and when that lands this reader is retired. Surfaced by
  Scott C. Wilson.

## [3.0.2] — 2026-09-28

### Changed

- **Order Confirmation preview is now byte-for-byte identical to the sent email.**
  The product row, the `"\n\t"` option/value attribute format, the one-time-charges
  row and the totals now match `order::send_order_email()` exactly (two had quietly
  diverged). A parity test reads `includes/classes/order.php` from a running store,
  evaluates core's own markup expressions, and fails if the preview ever drifts —
  verified identical across Zen Cart 1.5.8–3.0.0. Raised by Scott C. Wilson.

## [3.0.1] — 2026-09-28

### Fixed

- **Order Confirmation preview blanked on no-ship orders.** Pickup, virtual and
  other orders with no delivery address have `order->delivery` set to `false`;
  the checkout preview dereferenced `order->delivery['format_id']` and rendered a
  blank page. It now shows the delivery address as `n/a`, matching what
  `order::send_order_email()` sends for exactly those orders. Reported by
  Scott C. Wilson.

## [3.0.0] — 2026-09-09

A rewrite. Versions 1.x and 2.x, by Scott C. Wilson (That Software Guy), were
files copied into the admin directory plus an SQL patch, and previewed the
twelve Zen Cart emails that have template files. 3.0.0 is an encapsulated
zc_plugin with a different scope: every email the store can send, not just
the ones with templates.

### Added

- **Every core email.** The store copies of the order, welcome, coupon, gift
  certificate and status emails (the `_extra` modules, with the extra-info
  block core adds), the low stock notice, Ask a Question, the pending-review
  notice, the newsletter, the admin password reset, the admin sign-in code,
  the admin-account-changed notice and payment module alerts. Every module
  name `zen_mail()` is called with in Zen Cart 2.2.2 has an entry.
- **Add-on emails, found automatically.** Any installed plugin can ship an
  `email_preview/` directory of definition files and they appear in their own
  group. A store describes its own custom emails the same way, in
  `<admin>/includes/email_preview/`. Definitions are bundled for Social
  Contact Footer, Admin Add Customer, Fraud Screen, Back in Stock (both the
  Ceon and the simple add-on) and Recover Cart Sales (single and drip).
- **Unclaimed templates.** Any `email_template_*.html` no definition uses is
  listed under "Other templates found" and previewed with generic content.
- **Plain-text preview.** The text part, derived the way `zen_mail()` derives
  it on every supported release, including the disclaimers it appends to
  non-transactional mail. It is what a TEXT-Only customer receives.
- **Test sends.** Any email to any address, as HTML or plain text. The
  format is forced for that one send through core's own
  `NOTIFY_EMAIL_DETERMINING_EMAIL_FORMAT` notifier, so an address the store
  does not know (which core would send plain text) can still get the HTML.
  Tests go through the store's real transport and settings.
- **Social Contact Footer placeholder header.** SCF sends its emails with a
  blank spacer where the header image goes until one is uploaded on its
  Subscribers page. The preview and test send show a placeholder banner that
  says so instead, so nobody mistakes the blank for the finished email.
- **Hooks for other plugins.** Six notifiers fired through the admin
  notifier: definitions loaded, message built, an unknown page action, extra
  row buttons, a page-top box, and extra preview-strip lines. Documented in
  docs/CUSTOMIZING.md; Preview Email Pro builds on them.
- **The stylesheet named.** The preview strip names the `email_common.css`
  core pours into the template, and says when the template carries rules of
  its own or the template or message content uses inline styles, since those
  win over the stylesheet.
- **Unfilled placeholders flagged.** The preview strip lists every
  `$PLACEHOLDER` the template names that nothing filled. Core leaves them in
  the sent email as literal text.
- **Status strip** showing whether sending and HTML are on, the transport,
  and the template directory, so a test that does not arrive is explained
  before it is sent.
- **Invented sample data** when the store has no customers, orders, products
  or coupons yet, instead of the old "create some orders and try again".
- **Language files loaded directly**, both `lang.*.php` arrays and legacy
  `define()` files, honoring the template override folder, without relying
  on the admin language loader (Zen Cart 3.0.0 dropped define-file loading).

### Changed

- Installed through Plugin Manager; the 1.x/2.x SQL patch is no longer
  needed, and its `previewEmail` menu row is removed on install so a store
  upgrading from the old copy does not get two entries.
- The page moved from Customers to **Tools > Preview Email**.
- Sample records are chosen from the last twenty at random, as before, but
  from a query that never walks off the end of a short result set.

### Kept

- `direct_test.html` in the catalog root still supplies the body of the
  direct-email preview.
- A `custom_preview_email.php` defining `preview_email_custom()` still runs
  after every build, so an existing site customization keeps working.
- The Back in Stock and Recover Cart Sales previews, now self-guarding so
  they appear only when those add-ons are present.

### Versions 1.x and 2.x

See <https://github.com/scottcwilson/zencart_preview_email>.
