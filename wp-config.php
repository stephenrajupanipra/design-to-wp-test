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
define( 'DB_NAME', 'positivusdb' );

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
define( 'AUTH_KEY',         'mRMF*Pnu$X72XVe,s@faOW<HqcA}4G?x?1re:+>LfBe@uL [AEFk`V[vr:pW@W7m' );
define( 'SECURE_AUTH_KEY',  '!{E{MTo6h#kOv]HE9)Gu^J*!tq[@!S-m/NB)EHKK:8Xv^0Q?b7V;dQczgf8Tt2P^' );
define( 'LOGGED_IN_KEY',    'sTK3~4<C%<cm(5M-bWw922ckJK;aZU9b6AJ8LIs??70ruQ[B4.V&qI`/%>.Xjy0_' );
define( 'NONCE_KEY',        '2@S`KVkWCo0,$cHP2hHMLPeUQ5+^ogcW#2(W6bVu34*.V]mCbC!T=2=r#Hpq,%/=' );
define( 'AUTH_SALT',        'z^;!Gp8mHs&GLjy6D$[csR]o=e s!!#&g9[v&?+;0&sn;jlR%<xOL(+k/9^BezvR' );
define( 'SECURE_AUTH_SALT', '=bIK.Rk7l^<5U<l~bjug.x+I>7m(YwKnA!^r1P1gJ~fBBvOkwrAt_Q|~</+$>6MR' );
define( 'LOGGED_IN_SALT',   'zrmY^M??p,8:6yWHz;!&qY?=u~@X^?V[io3s@2*mzmyd6-D&RD Gcxu>ohmWzxkd' );
define( 'NONCE_SALT',       'u@If],?A r>O@Jkw2D#$GV4 X%%_ iRM1BW&54QULx7}}:Z)OfM>GowATV`Ap|ke' );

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
