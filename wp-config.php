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
 * * ABSPATH
 *
 * @link https://wordpress.org/support/article/editing-wp-config-php/
 *
 * @package WordPress
 */

// ** Database settings - You can get this info from your web host ** //
/** The name of the database for WordPress */
/** The name of the database for WordPress */
define( 'DB_NAME', 'dragonwaveons_db' );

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

/* Add site URL settings */
define('WP_HOME', 'http://localhost/Dragonwave');
define('WP_SITEURL', 'http://localhost/Dragonwave');

/* Add debug mode */
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);

/* Disable caching */
define('WP_CACHE', false);
define('DISABLE_CACHE', true);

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
define( 'AUTH_KEY',         '/0`VuoN*_;0QdzX<Coi<lPU3MA)RLyH}-V0rfjS-4#{9ZuABh3sZv]V|#MofpNMU' );
define( 'SECURE_AUTH_KEY',  'V8=78{pHa&kaJY6v!^=##{./f`(dOL7QPq`n3Na>=$3ZA)9 }_WU1Y{SQ|)/#`*Z' );
define( 'LOGGED_IN_KEY',    '67weF&&B/Nb3DhhnX.=Jj~y1HdGMfy$T|$ensv&hL)T(-XNi)NX%]9Mz}qw} CbW' );
define( 'NONCE_KEY',        '5W]`)Hm|%Oej{$7~,7T2+I9BeUdi,#%91hy%(:6.H8Q{J[Gh2+k}8(F,;-gRDct:' );
define( 'AUTH_SALT',        '#xju[rw}7Q/D/<RIb_Y#fx;*AtruRj^>!eq<R{%bXi~i4Yo>w@`yUFMe }smg`]w' );
define( 'SECURE_AUTH_SALT', '4VE5_-sX$.`.zR,FhCnDTru5sDE]+*t%7QnOPEl^>^%kI60v$N H=0UN?Yi+9h*5' );
define( 'LOGGED_IN_SALT',   'N>!0R0Uq5alp=~a:fid0^|*c%^>BI`:VDpt,6{% .RF#qG8.UU$ezaRp{)AuVRXj' );
define( 'NONCE_SALT',       '/k0myw#qa]P2=TS5byFGH0@EO-[%J!uc:wN/pe+CzSH%>.> oW`LGer$wBdiTODM' );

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
 * @link https://wordpress.org/support/article/debugging-in-wordpress/
 */
if ( ! defined( 'WP_DEBUG' ) ) {
	define( 'WP_DEBUG', false );
}

/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
