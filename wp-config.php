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
define( 'DB_NAME', 'sisi__project' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',         'g)]Mzh*kWDV?@DI;4sP*6#ZTr[hwmo^R@m3v$))!Y19W}7GrSPj>UE(koI9y>U,-' );
define( 'SECURE_AUTH_KEY',  'N_v<6~})xT$+;<kk625JrOJ.Pss@An-/V$#ETw~P?0E`g5kmk2joS*NY*2>>6?--' );
define( 'LOGGED_IN_KEY',    '@}ieR}h{MT[sQ}a/hNv}R-Y>a#pL#,V_.gcZ3uIT64DrhNl#1]nRsJ<~:B (DI]]' );
define( 'NONCE_KEY',        'ai(3}cI*X@u16Sm y]]eFt7VUVMdkgG^dEd82z{1.i2g:aqC[Cuo<9P[Smk._]U/' );
define( 'AUTH_SALT',        ';K.!,|R_kf;f4k34VU32D=PjrMG7PWUSw53dreU:Ew~%VDO8E!23bmZJ+l26wAya' );
define( 'SECURE_AUTH_SALT', '<+mRk@R^G{Su`nHQ:M-IC&lHMAijlL?Q8+bE{dn5[4FtulWl5K&!j:S *To<XVEu' );
define( 'LOGGED_IN_SALT',   '<[AyojF0j$eUr!`[|I9d5L[d)eKWn<PCwBiIzY!Yi9J</yp6&J:g]lm{6:([ssAD' );
define( 'NONCE_SALT',       '0(T6,G BI`)Y#BpeK[Ig4~C@=&j{_.Cr GEN$:SnGONX4yBnfA~Ua/&~lp91x2$(' );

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
