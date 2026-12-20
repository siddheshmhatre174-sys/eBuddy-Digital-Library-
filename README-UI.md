# eBuddy College E-Library — UI and Application Structure

- Shared cream, navy and blue design tokens are maintained in `css/site-theme.css`.
- The public homepage uses `css/homepage.css` and the same role-aware header/footer fragments as authenticated pages.
- Reusable navigation, footer and authentication helpers are in `includes/`.
- The header displays public links for guests, student links for student sessions, and administration links for admin sessions.
- The login/sign-up screen is consolidated in `logins.php`; there is no admin/student role-selection screen.
- The eBuddy wordmark is a vector SVG at `assets/ebuddy-logo.svg`; raster image assets have been removed.
- Stylesheets are stored in `css/`; browser scripts are stored in `js/`.
- Canonical database setup is in `database/schema.sql`; existing legacy installations should use `database/migrate_legacy.sql` after taking a backup.
