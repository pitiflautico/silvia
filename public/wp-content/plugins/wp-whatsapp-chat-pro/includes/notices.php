<?php

class QLWAPP_PRO_Notices
{

	protected static $_instance;

	var $free_name = 'WhatsApp Chat';
	var $free_slug = 'wp-whatsapp-chat';

	public function __construct()
	{
		$this->init();
	}

	public static function instance()
	{
		if (is_null(self::$_instance)) {
			self::$_instance = new self();
		}
		return self::$_instance;
	}

	public function init()
	{
		add_action('admin_notices', array($this, 'add_admin_notices'));
		add_filter('plugin_action_links_' . plugin_basename(QLWAPP_PRO_PLUGIN_FILE), array($this, 'add_action_links'));
	}

	function add_action_links($links)
	{

		$links[] = '<a target="_blank" href="' . QLWAPP_PRO_SUPPORT_URL . '">' . esc_html__('Support', 'wp-whatsapp-chat-pro') . '</a>';
		$links[] = '<a target="_blank" href="' . QLWAPP_PRO_LICENSES_URL . '">' . esc_html__('License', 'wp-whatsapp-chat-pro') . '</a>';

		return $links;
	}

	function add_admin_notices()
	{

		global $qlwapp_updater;

		$screen = get_current_screen();

		if (isset($screen->parent_file) && 'plugins.php' === $screen->parent_file && 'update' === $screen->id) {
			return;
		}

		$plugin = "{$this->free_slug}/{$this->free_slug}.php";

		if (is_plugin_active($plugin)) {

			// $activation = $qlwapp_updater->get_activation();
			$activation = null;

			if (empty($activation->success)) {
?>
				<div class="notice notice-error" data-notice_id="quadmenu-user-rating">
					<div class="notice-container" style="padding-top: 10px; padding-bottom: 10px; display: flex; justify-content: left; align-items: center;">
						<div class="notice-content" style="margin-left: 15px;">
							<p>
								<b><?php printf(esc_html__('Please activate your %s license key.', 'wp-whatsapp-chat-pro'), QLWAPP_PRO_PLUGIN_NAME); ?></b>
								<br />
								<?php esc_html_e('Please complete the license activation process to receive automatic updates and enable all premium features.', 'wp-whatsapp-chat-pro'); ?>
							</p>
							<a href="<?php echo esc_url(QLWAPP_PRO_ACTIVATE_URL); ?>" class="button-primary">
								<?php esc_html_e('Activate', 'wp-whatsapp-chat-pro'); ?>
							</a>
							<a href="<?php echo esc_url(QLWAPP_PRO_LICENSES_URL); ?>" class="button-secondary" target="_blank">
								<?php esc_html_e('Get license key', 'wp-whatsapp-chat-pro'); ?>
							</a>
							<a href="<?php echo esc_url(QLWAPP_PRO_SUPPORT_URL); ?>" target="_blank">
								<?php esc_html_e('Get support', 'wp-whatsapp-chat-pro'); ?>
							</a>
						</div>
					</div>
				</div>
			<?php
			}

			return;
		}

		if ($this->is_installed($plugin)) {

			if (!current_user_can('activate_plugins')) {
				return;
			}
			?>
			<div class="error">
				<p>
					<a href="<?php echo wp_nonce_url('plugins.php?action=activate&amp;plugin=' . $plugin . '&amp;plugin_status=all&amp;paged=1', 'activate-plugin_' . $plugin); ?>" class='button button-secondary'><?php printf(esc_html__('Activate %s', 'wp-whatsapp-chat-pro'), $this->free_name); ?></a>
					<?php printf(esc_html__('%1$s not working because you need to activate the %2$s plugin.', 'wp-whatsapp-chat-pro'), QLWAPP_PRO_PLUGIN_NAME, $this->free_name); ?>
				</p>
			</div>
		<?php
		} else {
			if (!current_user_can('install_plugins')) {
				return;
			}
		?>
			<div class="error">
				<p>
					<a href="<?php echo wp_nonce_url(self_admin_url("update.php?action=install-plugin&plugin={$this->free_slug}"), "install-plugin_{$this->free_slug}"); ?>" class='button button-secondary'><?php printf(esc_html__('Install %s', 'wp-whatsapp-chat-pro'), $this->free_name); ?></a>
					<?php printf(esc_html__('%1$s not working because you need to install the %2$s plugin.', 'wp-whatsapp-chat-pro'), QLWAPP_PRO_PLUGIN_NAME, $this->free_name); ?>
				</p>
			</div>
<?php
		}
	}

	function is_installed($path)
	{

		$installed_plugins = get_plugins();

		return isset($installed_plugins[$path]);
	}
}

QLWAPP_PRO_Notices::instance();
