<?php
define( 'WP_CACHE', true );
/**
 * The base configuration for WordPress
 *
 * The wp-config.php creation script uses this file during the installation.
 * You don't have to use the web site, you can copy this file to "wp-config.php"
 * and fill in the values.
 *
 * This file contains the following configurations:
 *
 * * Database settings
 * * Secret keys
 * * Database table prefix
 * * Localized language
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
define( 'DB_NAME', 'u521485282_K80nq' );

/** Database username */
define( 'DB_USER', 'u521485282_1iSi0' );

/** Database password */
define( 'DB_PASSWORD', 'aCvRHeXXYb' );

/** Database hostname */
define( 'DB_HOST', '127.0.0.1' );

/** Database charset to use in creating database tables. */
define( 'DB_CHARSET', 'utf8' );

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
define( 'AUTH_KEY',          '>5nujt)<d[cK|pupd7U9Y4h~m;zx>[30i|m00Ueg~F~,I#IICYT^qBel~F;vm;u&' );
define( 'SECURE_AUTH_KEY',   '3lMrDU+t%S OPII,s=aQIm)Qxkfnul,Vsc}I=&%bhXI1kbv)3p!Gk&I?PU:%r5}w' );
define( 'LOGGED_IN_KEY',     'r*tJU?ZJbwgY27W~*[T$svN:hLjT+0L7Y2&)2e)G}rg3BoZp8>%; [;1NB,T[d;4' );
define( 'NONCE_KEY',         '2MH_l0: KQrBYq9`;N_F$K/_p*oKh17Q_eRrB^#^kTXinCrM}C[}8/p?A)K)+,jb' );
define( 'AUTH_SALT',         'h:{oR#+9qwCq0pCqRSn (K(URQ}5)#Tq-<Q34s!gBD??1wC$1.?AJ v?gkTN0R,5' );
define( 'SECURE_AUTH_SALT',  ';+9xFqE8?T<r>yVNK{yJ{*Trr10VU?k2:Hl1hNG5|?:8y;2)Nc(SE-0[8OH6Hyz5' );
define( 'LOGGED_IN_SALT',    'T>V,xd+#+hnp_5K$WW}0ZTlzADgN=C<;Y>#+[nA/x9oncp@Nb(P9,}][mKUH1`-3' );
define( 'NONCE_SALT',        'JPt%0 +%beyB9`TAD*cdgI.b^|:{8OJ@:N_`+XDeK6`WUJ2 (sc~g`j2wTs A(LP' );
define( 'WP_CACHE_KEY_SALT', '*dLG<n8J5-:m DP,#0k7RD@/^.Mz,l>[xCji:W>G~:a6l[D*bvKcvcJ*1tiV8^W%' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'aso_';


/* Add any custom values between this line and the "stop editing" line. */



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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false);
}

define( 'FS_METHOD', 'direct' );
define( 'WP_AUTO_UPDATE_CORE', 'minor' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
