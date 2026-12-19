<?php

//Begin Really Simple Security session cookie settings
@ini_set('session.cookie_httponly', true);
@ini_set('session.cookie_secure', true);
@ini_set('session.use_only_cookies', true);
//END Really Simple Security cookie settings
//Begin Really Simple Security key
define('RSSSL_KEY', 'xB9m5tVaZ9nbzY3mriHGcaTYW0ayWyCPOTGkSZV1WgI0rEzCULc7QdxKkpMo4w2q');
//END Really Simple Security key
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
define( 'DB_NAME', 'wwwa4998_yuni2' );
/** Database username */
define( 'DB_USER', 'wwwa4998_yuni2' );
/** Database password */
define( 'DB_PASSWORD', 'CtZ4k_)9KF2i' );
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
define( 'AUTH_KEY',         'UXaKBT_`z3Y>|Cl4Q>9H>Qn8>$_7HuZ&5Vn$uP%4k|:(:0,>5(}6o{/FA^8Y$15]' );
define( 'SECURE_AUTH_KEY',  'BgLx-U bJ^-t{&R;_j_dW@u?{:4>m}s/3hUsYW}`MI7m+ZX~$foV5.eMytfU4Ls.' );
define( 'LOGGED_IN_KEY',    '3J(==9/2E.Fk[}AFlq(|w[A${]v;8%h~N*LmF&hlP&/YdCi%$|Tg=IeOJ3-Bs= 7' );
define( 'NONCE_KEY',        'sRJb-Hp%urwF?xSE)iHb*rvY_]GR_ts+H.om/g86ZW~i<gH_m4#<!CwliOuwtF)E' );
define( 'AUTH_SALT',        'H^(c{CzH$BZC[ =A#yV,{skfl_}>vii>X?Rh.M+yM+ZSn%/9p;fM(..#<QW9&~f,' );
define( 'SECURE_AUTH_SALT', 'LpRJK-Nt=>&X+$b|9BE[e0011]e@aohhxDG-K,NL&S4!jM=)UNN6xlys14B_Y0Uo' );
define( 'LOGGED_IN_SALT',   '@]7`UkWb?ZgB&2+gG%%,g/vS(eRCVL(@Gzf0i) [9Rl .;W*fx-KY/c]r5L^l(t)' );
define( 'NONCE_SALT',       'F>ZxEZH|ZG+_HX,+PbE$87M}&-DK9.;}=41cRB$wp}&y:]jmtcpVf$EV/H@?J(]w' );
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
define( 'FS_METHOD', 'direct' );
/* That's all, stop editing! Happy publishing. */
/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}
/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';