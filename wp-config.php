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
define( 'DB_NAME', 'Wordpress_ui' );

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
define( 'AUTH_KEY',         'T-h; 35XT({(Tvv~8xaZO}DHW[qJRd]ktqF%cl9EyHD3z}Q/{*5xz8haVzCJD1ti' );
define( 'SECURE_AUTH_KEY',  '(>[uPLjRK$!!c*L=S6JZUT[MBc<aiK[(!@Tne=<r>)Z.XenO]NBs%5&:*^ksyi7X' );
define( 'LOGGED_IN_KEY',    'HX-bb@VGfHOd.GvdG_JJK$:]>roRkoelr[BlVutv|.+Lmw2F5/sb$_dX7IF4Ft(_' );
define( 'NONCE_KEY',        'jq~2cp`*vKF3Jtn98uqQE[j<+*:$,&rT$OPocb0D0hhlr]W9@/a>Z7W4(oOt+J|O' );
define( 'AUTH_SALT',        '3CyEs6O<v98xRb?1LE*rNp NXYWZ_[W>7t-m:{MYq_+[rx5;{D-H(;edSpi?q%WX' );
define( 'SECURE_AUTH_SALT', 'L3|]DQBKiX.h<~5poqMr NSnGUWPZ@|7Uqp}>Wu%W4/-qGhc52Q;R[mX$ulNsSxR' );
define( 'LOGGED_IN_SALT',   'qiY7D&3g$JKr8MDz&Jv*|+@m|)qL-,[Rk_E}e}}bI^wlpyjA+pS02XL&5R;MzU5>' );
define( 'NONCE_SALT',       '_Bet<g9+GItZCi!m(B*yhoi^aT9]N)]llgUW.9BxP$3Bnk/r+:S;Zzq{tl,F/+qw' );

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
