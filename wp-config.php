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
define( 'DB_NAME', 'schlepp' );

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
define( 'AUTH_KEY',         '=Im(OoD$D=rm7RZz}fkdC}*7ajG0kU}rZo3pc o4aQ`M`N} cCI7G7ASP_bgb,G.' );
define( 'SECURE_AUTH_KEY',  'zE$Kfcxco41}HlOt~LdFe~ x{P7m2{?%  Toi%Y(Xdxd(nmtFD)f6zUWp,I}u,: ' );
define( 'LOGGED_IN_KEY',    'zTu19e/];l7q_MWLBC5>ltxz~.R6uE;kwdWI|V<507&1Aj,;*4eB1m8,b{^7}BiP' );
define( 'NONCE_KEY',        'jM#l.?%f>IrW{A]cJLg*h5=SON1h$0ceOSU_DHV](e;~BV4,S+m&BHKxQ:~GM2)q' );
define( 'AUTH_SALT',        ';qx.ti1W^RrVdq/E-?aI:RZ)>l:83}PIbJ#/nC!qkf>0%,^ex@S*fc,L5D?Ip[]i' );
define( 'SECURE_AUTH_SALT', 'PUI36r<,L`*sef})eqBALs;8~PgP{#O~s}.ius+R?)prg o|8eDzl@3Uli0,d){1' );
define( 'LOGGED_IN_SALT',   ',Kl}uhG1B3C-~GM_aHmX1FbA5M|BjdNX7sua)PcZC;K?r`L7bxfWMvmLi;i^XKsr' );
define( 'NONCE_SALT',       '|v_6F!7Z0!h05ekUvxr<Y@hNw7mQq.K?Dq+Lw4Eo*bM63]X~=#?t=v&b%$=a%Ht5' );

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
