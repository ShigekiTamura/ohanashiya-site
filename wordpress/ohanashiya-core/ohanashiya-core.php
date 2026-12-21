<?php
/**
 * Plugin Name: おはなし屋 管理機能
 * Description: 地域ボランティア 中央小おはなし屋のサイト用。活動記録の投稿タイプ、サイトの設定画面、専用の管理画面とログイン画面、初期データの読み込みを提供します。
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: おはなし屋 ホームページ制作
 * License: GPL-2.0-or-later
 * Text Domain: ohanashiya-core
 */

defined( 'ABSPATH' ) || exit;

define( 'OH_CORE_VERSION', '1.0.0' );
define( 'OH_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'OH_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once OH_CORE_DIR . 'inc/defaults.php';
require_once OH_CORE_DIR . 'inc/helpers.php';
require_once OH_CORE_DIR . 'inc/cpt.php';
require_once OH_CORE_DIR . 'inc/fields.php';
require_once OH_CORE_DIR . 'inc/settings.php';
require_once OH_CORE_DIR . 'inc/admin.php';
require_once OH_CORE_DIR . 'inc/login.php';
require_once OH_CORE_DIR . 'inc/seed.php';

register_activation_hook( __FILE__, 'oh_core_activate' );
function oh_core_activate() {
	oh_register_content_types();
	oh_add_member_role();
	flush_rewrite_rules();
}

register_deactivation_hook( __FILE__, function () {
	flush_rewrite_rules();
} );
