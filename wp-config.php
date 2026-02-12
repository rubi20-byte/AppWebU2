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
define( 'DB_NAME', 'wordpress2' );

/** Database username */
define( 'DB_USER', 'admin' );

/** Database password */
define( 'DB_PASSWORD', 'c527504a2e76165ad8be016080a33bca80e9e3d0696919ab' );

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
define( 'AUTH_KEY',         'QESx&f ]B*H&T/J:ZUwOtb@y2)P(1{l.a92C#?03 N2oaE9tnER~285^VcPHv53)' );
define( 'SECURE_AUTH_KEY',  '0/|OGUL**|$+Q1.z,qtjz/h6)yI[a#Ix,[aCUiSI=$h:oNGL)TSRJ%;C{Tj/92b4' );
define( 'LOGGED_IN_KEY',    '%Cc/S6l2-/n5C-@]1~XNdc$CV5 *$Z1vi&^jai=Q!se9sqmamDd|V:>[5OG.l9Gh' );
define( 'NONCE_KEY',        '{]YheEjpl.ZX735w(IzDk;PrX05dKpyo)1wG^>]2c<!bS[dH4g`xrFzg}Hq0jCCw' );
define( 'AUTH_SALT',        'fq0Ee#`~%bptX>-UsM8|v(E0@i8N2#X$HXD!haCH5CS6gq#:_n?vLV7rgW|DcP:%' );
define( 'SECURE_AUTH_SALT', 'u/dCkEB+x2a*@T-N)7]#QH? [PE8^<WC8TFktZj+;!/ <gEuQ]jk%1ANIj2G,8D3' );
define( 'LOGGED_IN_SALT',   'C%#cJnWBdvBC(2$[onieonM)YS5m~v?2ke=#{r8HyE2gT^_=Sx8(:OVm:V!6_ZWL' );
define( 'NONCE_SALT',       'f]lOdtC+g`y1f{uG^xI5Kl0l f*P.%C<v zf@A0Nz/dVr&JN{):8>(R://)/zH?T' );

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
$table_prefix = 'wp_';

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
