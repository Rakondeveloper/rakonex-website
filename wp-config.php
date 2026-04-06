<?php


define('WP_CACHE', true);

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
define( 'DB_NAME', 'rakonexcp1_wp_ejfxy' );

/** Database username */
define( 'DB_USER', 'rakonexcp1_wp_af5uf' );

/** Database password */
define( 'DB_PASSWORD', '?kK%0v5WJ%z_9OFe' );

/** Database hostname */
define( 'DB_HOST', 'localhost:3306' );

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
define('AUTH_KEY', 'qDPh@xcZ:58f2/!_a2bkzRgwRGqhURUuYM[N)@bH_4(97c2*8(92+gtQIwt11)0M');
define('SECURE_AUTH_KEY', 'O]374x]-W~~!~cf9ryt26+074xCP7Uxw~7q7L#41GkE!tKr5xy_aL7)]XVG1~:8X');
define('LOGGED_IN_KEY', 'xt*Sj/JA@JvEUD78@O|T]ryD+VLso;88]OyLNp596tX]-#3V*/4043Qhq8B8Z3][');
define('NONCE_KEY', '9V~0%]X/11QQ@F04[n##+6/F&-@q;9K7EnTC7Ga~u]U1d4!WdhQ6v92du]2:v%Nk');
define('AUTH_SALT', 'LVYXz&tB)#!v9!Wga~E3eIu%0fvSkeP53s9C4bc[q0kt87Km3O-]L3*!6v~h7pty');
define('SECURE_AUTH_SALT', '~-Zi*Ki5#/s(#i48(r)Jsyl-]5xV4Nz5YdW5*l#978U4T[3-Vd4H90i@|48+5/k5');
define('LOGGED_IN_SALT', 'A~3:(1TmKp8[24W6v;!Sr50wK+~us|sr]9L#6uec0%4d92#Tlfe3F9-110i8qA*&');
define('NONCE_SALT', 'K05-08n[@vkg[|B99Z50P)+1%B8)f|[(C6hnv*hHt![+2D62Z(5%fL6b+N2i23p8');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'KoZlUV_';


/* Add any custom values between this line and the "stop editing" line. */
define('DISABLE_WP_CRON', true);


define('WP_ALLOW_MULTISITE', true);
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
  define('WP_MEMORY_LIMIT', '512M');
define('WP_MAX_MEMORY_LIMIT', '512M');
 
 
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_DEBUG_DISPLAY', false );
/* That's all, stop editing! Happy publishing. */

define('WP_MEMORY_LIMIT', '512M');
define('WP_MAX_MEMORY_LIMIT', '512M');

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
