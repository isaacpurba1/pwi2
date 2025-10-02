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
define( 'DB_NAME', 'mywordpress' );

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
define( 'AUTH_KEY',         ':~k,EDQ&o0=KN0wkfR,SQ1Bc|kWG9 %kNxR=ER|OhKnd{xRQK|mJ;h<&BGQzCeG+' );
define( 'SECURE_AUTH_KEY',  'O$P!Thdaoz|#5T`0( ]4,jRnnZ#0.v S_;S3X})`NG!Y<[E,)){+ f]<4YE49mn%' );
define( 'LOGGED_IN_KEY',    'zq9I^UPf,]&r|a%9;x;QXaA$*Ps,<a/b&w[_EU8=42>.l{boC|OuAhyb*>dp]yOU' );
define( 'NONCE_KEY',        '/u.1[k{g.h4g<]l(Sy}HhluV^Yx=4edp->b20.AHr9}-g7B_eupCa+H<oEKbiR$/' );
define( 'AUTH_SALT',        'Acr@~{K2Vad4^Tso@1{#P?LD7-TF<tBkh4A~?J/uJT(#m[dC3sO0Ye#F3o$fKI*H' );
define( 'SECURE_AUTH_SALT', 'k{yW|jA={Mb{WSmBXWA:NNupw0Q&vTO:Ce3LLMoR~p5^oex>&[_`)uwnRr83ydK-' );
define( 'LOGGED_IN_SALT',   'CuRq8J6Z<=9Iw~h7oxJ_v+4JAS6/)81kvz#J~rWu]O5N{IQJI1<yEiJ=Q9]ZaT{=' );
define( 'NONCE_SALT',       '/ X7(~PBTicS$Twn)]B7rmVzJOK;9[cPR8)>3kHY`0a1N^U>DH+vv&X73!YnX5ts' );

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
$table_prefix = 'wp34_';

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
