<?php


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
define('DB_NAME', 'k145143_wp_1zlpy');

/** Database username */
define('DB_USER', 'k145143_wp_hsbpv');

/** Database password */
define('DB_PASSWORD', 'R#%j@ypHz8!8a21N');

/** Database hostname */
define('DB_HOST', '10.35.46.11:3306');

/** Database charset to use in creating database tables. */
define('DB_CHARSET', 'utf8');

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
define('AUTH_KEY', 'hPb7]FE-!_tpZ&RmfdAsjlQI;(14O(ONw8hI9UnlwLfiTz!Gjq*zmQ_7exnN;6am');
define('SECURE_AUTH_KEY', '4jA%3OfQBUg[fyDA2dSrAmqsp5)fwqj1EIZ~E-n1Xm@M2IWXxdEq_btyEIiH@04i');
define('LOGGED_IN_KEY', 'g!+!ItEa7_IT;q+U:!Gd36EeU(jryjfxMgyk(9vl4!YhjuC!gtX)bg)8H]uv#rVd');
define('NONCE_KEY', '2dT3E_1M4fQMZhG-)PcZ5]~usDjoY;cNBwbe(s:DM#70vuto]##M+TtHX0]T0]Ch');
define('AUTH_SALT', 'p2!klCNWjp+U@6x7Z2OjAtW9:+foREhB0KYV[nKxa:]1g:VZ]Z/Z8AF/HtocLNLu');
define('SECURE_AUTH_SALT', 'BWZrQKxWr2+iYAOJ&ZVFLEUaD)q3qpdxb0)OPCgVUR%wCE)@~);nvZM|%n5VS@DE');
define('LOGGED_IN_SALT', '8~@2D@#(4-3(v4HHowG&zT0S(Rg#&+gt:(q]oQXsuL]kFS%41!k5H6b2VK]xND(-');
define('NONCE_SALT', 'Kb!G!Cj8Xkq05S;LQaYsJZ8yZTV8_0k+wmA/#QjmqJx9v|]HVTF&muWjo)Gs_E8U');


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'Md8MTYQk_';


/* Add any custom values between this line and the "stop editing" line. */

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
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

define( 'WP_CACHE_KEY_SALT', '4a22d75b66fda4039daaeb303b885d6f' );
define( 'WP_DEBUG_DISPLAY', false );
define( 'WC_GZD_ENCRYPTION_KEY', 'a6d0f6bbe72bb763d841b584dd7601ee335243efa87a1a6ebbf53eafa83e7e3b' );

define( 'MICINTERART_PAYPAL_EMAIL', 'info@micinterart.de' );

define( 'WC_SHIPTASTIC_ENCRYPTION_KEY', 'df5f0beeef5c5dda50bce47b1ee08f6d789a791f87e5ecbcb775986722568036' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
