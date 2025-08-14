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
define( 'DB_NAME', 'new-lab' );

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
define( 'AUTH_KEY',         '1Le<Nr1J<rC`iNoE=NN+[XkvtGZrwG;Li8lQ@Jtv_w;b[-.l)}AvEc+QfvZ-(E?C' );
define( 'SECURE_AUTH_KEY',  'LH:A]+P@,=aNu8ip/Ne|h7Qq^7G }W:>,d56y9u)3nyTMoyzd`gZRB^JDzzR(,or' );
define( 'LOGGED_IN_KEY',    't{JyM+-p`;(YAl~&ZQm6uJC*Zr]C=JUYmIkO0,{@Xayih&2|tGS%I,^BOMGMcd{g' );
define( 'NONCE_KEY',        'PM~$_c66o[$S4x$P`,wEx+|xUHmw%[]uS:pnzIcp;>h,DCkd86D<y:TH/&+G(NP}' );
define( 'AUTH_SALT',        'Hb]Tt5=Sygrd}QR5P=#oV7^eCPMIOVhR*`)Lq>vC)DhxS]_8aZ]d-N?)3=1YSW8U' );
define( 'SECURE_AUTH_SALT', '=7nQ)ylc*Me|B+UJskN`!5#HlvQb.7BrM>~M]D}-Y)w%wEau-TNKQ_;Hx[Qv(mqy' );
define( 'LOGGED_IN_SALT',   'KSp/F=sF[?1ZdW0|BzOp}LR%V#29^ju<~t4GsKtquW8e+umDdZOjk){b5Qazcg<W' );
define( 'NONCE_SALT',       '&,<<P/#85&(/V2,hRHA4XI$&rnuV!;h-Gh&am{z|wDChy/uV*#-&TE>-A/Z85Ox}' );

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
