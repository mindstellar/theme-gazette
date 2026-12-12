# Gazette

Gazette is a **child theme of [Storefront](https://mindstellar.com/themes/storefront/)** for Shopclass classifieds. Its front page reads like a local paper. Readers can scan ads in compact columns, browse by category or search by town.

![Gazette front page](screenshot.png)

## Requirements

- Shopclass 7.1.8 or later in classifieds mode
- PHP 8.2 or later
- Storefront installed alongside Gazette. On Shopclass 7.1.8, use [Storefront 2.7.2](https://github.com/mindstellar/theme-storefront/releases/tag/v2.7.2).
- No plugins required.

## Install

1. Open **Appearance → Manage themes** and check that Storefront is installed.
2. Find Gazette in **Browse** or upload `gazette_X.Y.Z.zip` from the [releases](https://github.com/mindstellar/theme-gazette/releases).
3. Click **Install**, then **Activate** on Gazette. Keep Storefront installed.

For a manual install, put the two themes in `oc-content/themes/storefront/` and `oc-content/themes/gazette/`.

## Set up

1. Open **Appearance → Customise** and choose **Gazette front page**.
2. Open **Search cover** to change the headline and photograph.
3. Arrange the category directory, latest listings and featured listings.
4. Open **Look** to choose a colour, light or dark mode and a listing layout. Preview the phone and desktop views, then click **Publish**.

## Features

- Choose compact columns for text-heavy ads or a photo gallery for visual listings.
- Ads without photos use the full column.
- Use the moon or sun in the header to switch between light and dark mode. The browser remembers your choice.
- Buyers who need to sign in to contact a seller return to the same ad.
- Sellers can edit their ads and manage photos from their listings.

## Customising

- **Appearance → Gazette** offers Claret, Pine and Ocean colours. Follow the device setting or choose light or dark. Set the photo width, show or hide summaries and choose how many related ads to show.
- **Appearance → Menus** lets you set different links for guests and signed-in members. Menus support three levels. Save an empty menu to hide it.
- **Appearance → Manage widgets** controls the front page, search and listing sidebars, dashboard and footer.
- **Appearance → Customise** also lets you add blocks above search results and below listing details. To add a form, enable placement under **Forms → Manage forms**, then choose the **Form** block.

## For developers

Gazette supplies the front page, listing details, header and footer. Storefront supplies the posting and editing forms and shared account views.

- `inc/customiser.php` registers the settings and block locations `gazette-board`, `gazette-results` and `gazette-listing`.
- `inc/menus.php` defines the menu locations and defaults.
- `css/gazette.css` loads after Storefront's stylesheet. No build step is needed.
- Gazette strings use the `gazette` text domain. The translation template is `languages/gazette.pot`.

## Support

Report bugs in [Gazette issues](https://github.com/mindstellar/theme-gazette/issues). Include your Shopclass, Storefront and Gazette versions.

## License

Gazette is licensed under GPL-3.0-or-later. See `LICENSE`.

Fraunces uses the SIL Open Font License. See `fonts/OFL.txt`.

The cover photograph is [Couch Furniture](https://stocksnap.io/photo/couch-furniture-TQNWBTLHLY) by Kristin Hardwick, released under CC0.
