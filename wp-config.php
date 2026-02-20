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
define( 'DB_NAME', 'word2' );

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
define( 'AUTH_KEY',         '0+_EC3Zo~ub4M-;$KK{D-1wQW[ ~qp4=a!oT J?GIKw!O-V?]V-aX8 f>K Ng&Rv' );
define( 'SECURE_AUTH_KEY',  'ky<NE=R4oCcl^ILKK0R+46^aL_0-p+TC2}{Eq:s_S,F4qbiDk[bo4c20_X8wC8sd' );
define( 'LOGGED_IN_KEY',    '3my2^3<=ZcxoDsM;EG`lZRQsYz@3aL-NV*Av@yx@3bmKWVYb&G6u6i=o]+7j)S=2' );
define( 'NONCE_KEY',        'b`xkfdRy&Esz}#ec/>Doh(7i!+q@FQJ<a,}hr^DHASlYoI@R(X,6gDk]ZjjqEh!x' );
define( 'AUTH_SALT',        '+z<|LN.w9mJ(`Ts[Uicv}?:TDhf$2Ze5r5I`B}l9U6;7?y}j|yMApD$NNXAOy>t{' );
define( 'SECURE_AUTH_SALT', 's@9y1OU mkb,$-R){=B`Mtz}K*y}K#e/aT,aG-Oc#6EE,r^%je_ $^X~^>3h0Q0O' );
define( 'LOGGED_IN_SALT',   'z@MWA}?q9;i&oo}dg&H76Rk)@Zir,R&HPk5L(7;<pBxZXU-ht7`02yZYXxgb%EPz' );
define( 'NONCE_SALT',       'dt,QWz^HfsbOWjvrj%irrMZh=Z}(1`jO@Dx(vP@cLNL.z_l:7W3&)9#)}~]bGn&h' );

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
