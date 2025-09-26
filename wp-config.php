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
define( 'DB_NAME', 'local' );

/** Database username */
define( 'DB_USER', 'root' );

/** Database password */
define( 'DB_PASSWORD', 'root' );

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
define( 'AUTH_KEY',          'lLXN9.vqpkoD|T*>H oYUL]m<3$3W3RQOm2Toy]Mi (u?8E3,3khdH@Z`a7P![WS' );
define( 'SECURE_AUTH_KEY',   'yRhnl9b`Z0we{p5M}&5.#AU--MUnSqzo3qTG+#P8e$NL,`4= ~S3dL{$*r1G^g:!' );
define( 'LOGGED_IN_KEY',     'nOD(F|&D3 m?|`UT-W[?gHIvr(*xIYUCnS( CgmHeF?@KQU3zve@OQv,o26X=Pux' );
define( 'NONCE_KEY',         'mwo~oo}YcZX&70s2QeKSKoXc$|j<0V!P=:HnQ2-U{9Oj3WVeO+RF#N3~AL*}b/s#' );
define( 'AUTH_SALT',         '9;E2<b^<$r?VbZN_Wf~rhOd`_h2A)_VQGoZVYG0L^$j:e7ZK2]k90M$/.L>v99]s' );
define( 'SECURE_AUTH_SALT',  'e*+V7$B[XD;$?ob>)5mn[HgTI1{:PZd;8Nmkjhc18$k~Xk:}2t>,4Y?46r#{;=46' );
define( 'LOGGED_IN_SALT',    'heSZ=c}+/!&-do/bxZFlRnc[;f(S*gfVo)JpcF]QUi;gO(W|ttT49,[mmS)>|;jR' );
define( 'NONCE_SALT',        '!zdeZaw 0[$FKXKJ~aG$///c[VWh/I9[TW5&2c=m^AvW5!xEm:[-c|fFk%Y`eUuT' );
define( 'WP_CACHE_KEY_SALT', 'EuJx4Bpfta1@q%w#r6``>PagV5|)Z$6wbKP}O1@i(@=.klDQ|?& :FWhf%1N]p S' );


/**#@-*/

/**
 * WordPress database table prefix.
 *
 * You can have multiple installations in one database if you give each
 * a unique prefix. Only numbers, letters, and underscores please!
 */
$table_prefix = 'wp_';


/* Add any custom values between this line and the "stop editing" line. */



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

define( 'WP_ENVIRONMENT_TYPE', 'local' );
/* That's all, stop editing! Happy publishing. */

/** Absolute path to the WordPress directory. */
if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/** Sets up WordPress vars and included files. */
require_once ABSPATH . 'wp-settings.php';
