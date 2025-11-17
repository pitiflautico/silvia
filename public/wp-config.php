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
define( 'DB_NAME', 'silviatorner' );

/** Database username */
define( 'DB_USER', 'silviatorner' );

/** Database password */
define( 'DB_PASSWORD', 'sjmita069c080dkeg1de' );

/** Database hostname */
define( 'DB_HOST', 'localhost' );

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
define( 'AUTH_KEY',          'Jt-|}`%b+^gC6r;/oN|bS9zQ[O+q~/~^ZWWK{/4J#C)@xcT|Mh^TH3X`]1ZxhE<>' );
define( 'SECURE_AUTH_KEY',   '839@g;rWb]fnj!#/r^-YKAwzCdax[0Bj;P?YJM_3h@Ft F~1Wy_fra?m<4nkVK%#' );
define( 'LOGGED_IN_KEY',     'w*A$>*T!z`X}GexgwVA>,J;3hahYTsC[l1uo)<=m<iR@`FXFge9&;tJA6^p/IMqj' );
define( 'NONCE_KEY',         '})K2ygh/.l`qu-JM7Z1l[F9ZtYSqnWB&*aI;hPGBSY{)gOU+rN=MnoGIvrbBkrS<' );
define( 'AUTH_SALT',         '_?Z5nZ]?Pj lf[tecTVp@3FGu0]))6TU5KHx7#Plj_vF/)=+j}c19Q=9MhgkKv}<' );
define( 'SECURE_AUTH_SALT',  '($~QYs1Sq|AZp~?CP!1Bh4V?N[jo?(YkAp3Y51s7|cJiaAwxr+:NL,`zWcGUc*b2' );
define( 'LOGGED_IN_SALT',    'q+aOlarOy`9b=5U>O>yor&nO?DwEfjf7^4G3bh<P376u{|xO::jV0NMa/C?AvoU_' );
define( 'NONCE_SALT',        'hMuM`z;BVhS=7h9qlH6LJYqu0H.W7+8w& wy=noiwSa=OGxP$r9DB8_UlmcmVw@$' );
define( 'WP_CACHE_KEY_SALT', '_M_5{hwO@MCk][*D4bRT<30}pAVQ2F9rg.N~4KmY-@SJz7qj0v,znIG`1/RXkSbW' );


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
define( 'WP_DEBUG', false );


/* Add any custom values between this line and the "stop editing" line. */



/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
