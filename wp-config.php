<?php
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the website, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * ABSPATH
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'cinebol' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', '' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8mb4' );

/** The database collate type. Don't change this if in doubt. */
define( 'DB_COLLATE', '' );

/**#@+
 * Authentication unique keys and salts.
 *
 * Change these to different unique phrases! You can generate these using
 * the {@link https://api.wordpress.org/secret-key/1.1/salt/ WordPress.org secret-key service}.
 *
 * You can change these at any point in time to invalidate all existing cookies.
 * This will force all users to have to log in again.
 *
 * @since 2.6.0
 */
define( 'AUTH_KEY',         '#cZc)+g5+?Up:h0o5%Tk[b3J1l}*cZ[tN[D}|(,*MkiN=Zo~{F5N%nNB`RY6VqVd' );
define( 'SECURE_AUTH_KEY',  'ARvyD(zQUVVKaKJXv&t_;:/?Edxol$RB|cYkW.P4{}b`7yj|B/J*Sxe Jog@s~ ;' );
define( 'LOGGED_IN_KEY',    'sT4TM8}:n,?C}5hw|[_[5eXE:e$}#uJ`!zM8VL ;w7t$J?>Wc)@qnRjun`&{qgG>' );
define( 'NONCE_KEY',        '{#^Rq(+H5 d]`@HA`+{S^M?<g^xi4$UxC4PwSPyV_*DenozzYu Hu#70n[YkBBeu' );
define( 'AUTH_SALT',        'Un:}vW2}-#BA/,:!|Lqcp{Z)<N@Fh=Cd$d:Tmx]%ktTn0z0QUpF,A8!`d+im.X;H' );
define( 'SECURE_AUTH_SALT', '{[u/-1ZU&JK7$*_/wKwnowi(;RFxtoR_AgkW45$:S!h&i[Nn0TxjmC(=.Y+]FcBs' );
define( 'LOGGED_IN_SALT',   'h14+e.PpBv6r_jsG`XIobE[u@mrXv^y,hsJKOyy?7`G#)U#yNE&d(:1:G%*_AyC7' );
define( 'NONCE_SALT',       '-1tGuD[Z/rkB5&cA-L;I<8u9WD1E8Z6JYndJspn%E~!CS$X&6Nf9L9#?*S,ScvR-' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 *
 * At the installation time, database tables are created with the specified prefix.
 * Changing this value after WordPress is installed will make your site think
 * it has not been installed.
 *
 * @link https://developer.wordpress.org/advanced-administration/wordpress/wp-config/#table-prefix
 */
$table_prefix = 'zzp_';

/**
 * For developers: WordPress debugging mode.
 *
 * Change this to true to enable the display of notices during development.
 * It is strongly recommended that plugin and theme developers use WP_DEBUG
 * in their development environments.
 *
 * For information on other constants that can be used for debugging,
 * visit the documentation.
 *
 * @link https://developer.wordpress.org/advanced-administration/debug/debug-wordpress/
 */
define( 'WP_DEBUG', false );

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
