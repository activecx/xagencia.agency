# Xagencia website: WordPress theme

The Xagencia website as a WordPress theme, for **www.xagencia.pro**.

- `xagencia/`: the theme. Upload it as a zip in **Appearance > Themes > Add New Theme > Upload Theme**, or use the ready zip from the latest release.
- `HANDOFF.md`: step-by-step install on xagencia.pro (backup, bring WordPress back, install, import, checks, undo).
- `.cpanel.yml`: optional cPanel Git deploy of the theme folder only.

The earlier static (non-WordPress) version is kept on the `static-site` branch.

## What is editable in WordPress

| Where in the admin | What |
|---|---|
| Appearance > Customize > Xagencia home page | Every text and picture on the home page, section by section |
| Customize > Site Identity | Logo, site icon, site title |
| Work | Gallery pictures: picture, description, tab (Design / Branding / Photography), sector, order |
| Clients | Client logos: logo, name, order |
| Enquiries | Copies of every message sent from the form (also emailed) |
| Tools > Xagencia content | One-time import of the bundled work pictures and client logos |
| Appearance > Menus | Optional own menu for "Main menu" and "Footer menu" |

Requires WordPress 6.0+ and PHP 7.4+. No plugins needed.
