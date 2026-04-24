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
define( 'DB_NAME', 'u505566271_b0Tes' );

/** Database username */
define( 'DB_USER', 'u505566271_tdcBu' );

/** Database password */
define( 'DB_PASSWORD', 'T5fGHNQlmG' );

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
define( 'AUTH_KEY',          'fPKlQ6u8>A03c!>$>wW%Tmy;Pr.3Pg>()<.T7r86yv[7v@&TP?L=IMx^_QV{z{+J' );
define( 'SECURE_AUTH_KEY',   'BOP/vRfQ>;z~h?Sp4&ts%YSY%ub0~XpIi+eV_4!,}%kh[+d*G7_}Lr./}4~t!C58' );
define( 'LOGGED_IN_KEY',     '6OUnWH2=~4b!mwtjKB,L)ZBhM%KjgUTBrt=y,YW1$&lU91*Pu Y,]OtPl>A_eD/K' );
define( 'NONCE_KEY',         'JO&}iJ:u]Pl*9*~BwlEc4tn4qs;u3g|Sk`Z@(`7naEu_(:EWnhT5=#4^[5eu20d]' );
define( 'AUTH_SALT',         ',fR#bKx6uQdTjBtir-t$2T2]Q`)|x_bO,,Dc:,p$pVV,|muqJ|-Yp|)I+lH{sZDx' );
define( 'SECURE_AUTH_SALT',  'H?brs>dPmj[lPtbY?5XY^lT$e|6BIF|6zh< ouKQv_)?krjR(/6^A{gt*fKDR8Sd' );
define( 'LOGGED_IN_SALT',    'OXYDWoORUE@y~WAsL(|pxo)iEtW(]If#rrDvh]v$):xT~Dh>_VfG?o8&$sl#| V~' );
define( 'NONCE_SALT',        'If/*9TbvkrPw#oh1W,2[2J`4p>u6*aoaCPY?P5D7w1L}xnI<qa/[!:g8;=GHHvtE' );
define( 'WP_CACHE_KEY_SALT', 'x+x7iaahoxmDH8;]MD+8Bh[nTR_,@qx!>`Yz3w8=anEcu:XCgY=FWMu%D}LQQgSO' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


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
	define( 'WP_DEBUG', false );
}

define( 'FS_METHOD', 'direct' );
define( 'COOKIEHASH', '55d620068c789eb60270da83b615528a' );
define( 'WP_AUTO_UPDATE_CORE', false );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
