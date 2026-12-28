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
 * @link https://wordpress.org/documentation/article/editing-wp-config-php/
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
define( 'AUTH_KEY',         'KzkB@!_97U&jns}4^B6(Gl=_#aWA_+Sv@s__xZf3q?](gT)MyvdYEdjnA<d[?{U4' );
define( 'SECURE_AUTH_KEY',  '[V%oj$^HwyFMU@IHn)uRXjQjY=gyl.~{(K_,F5$Fp(|^|ur}HdLQ2`|y br!:=e&' );
define( 'LOGGED_IN_KEY',    'IA&&C1)Es1=8inuLbr:*A)0+%(c.h1>9(|(A?ps{a*6w!8Z-9? `Ym-;Jzu%[#B.' );
define( 'NONCE_KEY',        '(7-}>h/D&r6$^lyq63T?KJ&Olz8Wo$FVF*$sse68IzJ<<Co#.W KSA=CVVC85(Xy' );
define( 'AUTH_SALT',        '&[VN@VX(`cporU.tdu*o#8_p2+2TV5t#k_f7.BJQj>3?G8 >yn<bm;B%_wM0.GXG' );
define( 'SECURE_AUTH_SALT', 'ha74C#NebSI`tmqy%hqe9H.#R,g)9]FRdBcx`P-%F 8>b.k#<rgm]NDQsh%&)t*A' );
define( 'LOGGED_IN_SALT',   'VRfm]I?^H.5n_nh+Ty2NTu!}O!LAv-bAP1j#<t,PN>A^B/P,/?riK& g0kyTU]6j' );
define( 'NONCE_SALT',       '3d12D ^{t7j~Zd ]+z;&`bqE~>Oysk7>E?{NG1CfVzOI-4=}l%baPOZ#;>FvT%%c' );

/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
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
 * @link https://wordpress.org/documentation/article/debugging-in-wordpress/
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
