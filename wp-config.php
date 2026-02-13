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
define( 'DB_NAME', 'school' );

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
define( 'AUTH_KEY',         'u2^{kbn[sW{FKPywg|.bi#VP|Q4e1pz(*sEspK?KDJfycdjBwqsO#B`KG5qrhHnW' );
define( 'SECURE_AUTH_KEY',  ')_%Vgutzq,%eLng2/BC,Oy*SAl/9p`)rZ0 dq/_>?x1.OI,y2)BPT[7/,CTy9//y' );
define( 'LOGGED_IN_KEY',    '5crKHzfvB~IPj[qY=%>&Vozt1r>.3lP-0LN(cy37Z (uPSi1xqDlCa|3`Uk i_%>' );
define( 'NONCE_KEY',        '496Ap+{X-e&kkR{&16gP#(%?]goS^-XoH?K_;d>9yw_s+JPhFD{W3nKv0On4q1MU' );
define( 'AUTH_SALT',        'Fm?%.]X)];zKUY2G|#!taZAy#5/g6RC[cK{wB1]wO,*qwDREQ9[U@-`szl0K :WU' );
define( 'SECURE_AUTH_SALT', 'QQnJWZ7wSO}l2#2|T9`n}2MuE0ODM>gH;~Gavqy#Ncfd3D}:)6wvv95nKuo39_Tm' );
define( 'LOGGED_IN_SALT',   'b3kqYY1[3^p! 9?wa8aH6op.Pru7.4y5mF*tSVM.cFc8*y(pd[h4I:(XfD+odv*O' );
define( 'NONCE_SALT',       'zR]D1/mE-GZZS^)b8K3_r*TOy`=Tl>@LivX[N=5( lu7oHap9PHEq7cTqJ6=t%^s' );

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
