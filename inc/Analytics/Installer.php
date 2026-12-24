<?php

namespace H5APPlayer\Analytics;

if (!defined('ABSPATH')) {
	exit;
}

class Installer
{
	// 2: a listen is unique per player too, so the same file in two players on one page counts for both.
	const DB_VERSION = '2';
	const VERSION_OPTION = 'h5ap_analytics_db_version';

	public static function table($name)
	{
		global $wpdb;
		return $wpdb->prefix . 'h5ap_' . $name;
	}

	public static function is_installed()
	{
		return get_option(self::VERSION_OPTION) === self::DB_VERSION;
	}

	const LEGACY_DAYS_OPTION = 'h5ap_analytics_legacy_days';

	// A site that already ran analytics before this version (tables installed, "Enable Analytics" never saved) keeps its
	// history, but counting is paused until an admin turns it on (Consent). The old retention setting (default 90 days)
	// still applies to listen records, and daily totals are not removed. Runs once; new installs and sites that chose a
	// setting are not touched.
	public static function migrate_legacy_site()
	{
		if (!self::is_installed() || get_option(self::LEGACY_DAYS_OPTION) !== false) {
			return;
		}
		$settings = get_option(Options::OPTION);
		$settings = is_array($settings) ? $settings : array();
		if (array_key_exists('analytics_enable', $settings)) {
			update_option(self::LEGACY_DAYS_OPTION, '0', false);
			return;
		}
		$days = isset($settings['analytics_retention']) ? (int) $settings['analytics_retention'] : 90;
		$days = max(30, min(730, $days));
		update_option(self::LEGACY_DAYS_OPTION, (string) $days, false);
		$settings['analytics_enable'] = '0';
		update_option(Options::OPTION, $settings);
	}

	// Runs on admin_init only, so schema work never happens on a visitor's request.
	public static function maybe_install()
	{
		if (self::is_installed()) {
			self::migrate_legacy_site();
			return;
		}

		// Two admin requests at the same time (for example a bulk activation) must not both create the tables:
		// the second one would hit "Table already exists". Only the request that takes the lock installs.
		if (!self::take_install_lock()) {
			return;
		}
		try {
			self::install_tables();
		} finally {
			delete_option(self::INSTALL_LOCK_OPTION);
		}
	}

	const INSTALL_LOCK_OPTION = 'h5ap_analytics_install_lock';

	/**
	 * INSERT IGNORE is atomic: only one request can add the lock row. A lock older than a minute is left
	 * over from a request that stopped, so it is removed and the next admin request installs.
	 */
	private static function take_install_lock()
	{
		global $wpdb;
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- atomic lock row in the options table.
		$added = $wpdb->query($wpdb->prepare("INSERT IGNORE INTO {$wpdb->options} (option_name, option_value, autoload) VALUES (%s, %s, 'no')", self::INSTALL_LOCK_OPTION, (string) time()));
		if ($added) {
			return true;
		}
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- read the lock row without the options cache.
		$since = (int) $wpdb->get_var($wpdb->prepare("SELECT option_value FROM {$wpdb->options} WHERE option_name = %s", self::INSTALL_LOCK_OPTION));
		if ($since < time() - MINUTE_IN_SECONDS) {
			delete_option(self::INSTALL_LOCK_OPTION);
		}
		return false;
	}

	private static function install_tables()
	{
		// A site that never had the analytics tables has not chosen to be counted, so analytics starts switched off there.
		// Sites that already run analytics keep their setting.
		$first_install = get_option(self::VERSION_OPTION) === false;

		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset = $wpdb->get_charset_collate();
		$tracks = self::table('tracks');
		$listens = self::table('listens');
		$daily = self::table('daily');

		// Tables already in the database mean analytics ran here before, so its setting is left alone.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the plugin's own analytics table.
		if ($first_install && $wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($tracks))) === $tracks) {
			$first_install = false;
		}

		// Version 1 had the listen key without player_ref. dbDelta never changes an existing index, so drop it and let dbDelta add the new one.
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the plugin's own analytics tables.
		if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($listens))) === $listens) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the plugin's own analytics tables.
			$key_columns = $wpdb->get_col($wpdb->prepare('SHOW INDEX FROM %i WHERE Key_name = %s', $listens, 'listen'), 4);
			if ($key_columns && !in_array('player_ref', $key_columns, true)) {
				// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.DB.DirectDatabaseQuery.SchemaChange -- the plugin's own analytics tables.
				$wpdb->query($wpdb->prepare('ALTER TABLE %i DROP INDEX listen', $listens));
			}
		}

		dbDelta("CREATE TABLE {$tracks} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  track_key char(40) NOT NULL,
  source text NOT NULL,
  title varchar(255) NOT NULL DEFAULT '',
  type varchar(10) NOT NULL DEFAULT 'audio',
  created_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY track_key (track_key)
) {$charset};");

		dbDelta("CREATE TABLE {$listens} (
  id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  track_id bigint(20) unsigned NOT NULL,
  page_id bigint(20) unsigned NOT NULL DEFAULT 0,
  player_ref bigint(20) unsigned NOT NULL DEFAULT 0,
  page_type varchar(10) NOT NULL DEFAULT '',
  surface varchar(12) NOT NULL DEFAULT '',
  visitor_hash char(16) NOT NULL,
  session_key char(16) NOT NULL,
  seconds int(10) unsigned NOT NULL DEFAULT 0,
  progress_max tinyint(3) unsigned NOT NULL DEFAULT 0,
  completed tinyint(1) unsigned NOT NULL DEFAULT 0,
  device varchar(8) NOT NULL DEFAULT '',
  browser varchar(16) NOT NULL DEFAULT '',
  ref_domain varchar(100) NOT NULL DEFAULT '',
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  PRIMARY KEY  (id),
  UNIQUE KEY listen (session_key,track_id,page_id,player_ref),
  KEY track_created (track_id,created_at),
  KEY visitor_created (visitor_hash,created_at),
  KEY created_at (created_at)
) {$charset};");

		dbDelta("CREATE TABLE {$daily} (
  date date NOT NULL,
  track_id bigint(20) unsigned NOT NULL DEFAULT 0,
  page_id bigint(20) unsigned NOT NULL DEFAULT 0,
  player_ref bigint(20) unsigned NOT NULL DEFAULT 0,
  metric varchar(12) NOT NULL,
  label varchar(100) NOT NULL DEFAULT '',
  value bigint(20) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY  (date,track_id,page_id,player_ref,metric,label),
  KEY metric_date (metric,date),
  KEY player_metric (player_ref,metric)
) {$charset};");

		// Only mark as installed when every table really exists, so a failed run retries next time.
		foreach ([$tracks, $listens, $daily] as $name) {
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the plugin's own analytics tables.
			if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($name))) !== $name) {
				return;
			}
		}
		update_option(self::VERSION_OPTION, self::DB_VERSION, false);

		if ($first_install) {
			$settings = get_option(Options::OPTION);
			$settings = is_array($settings) ? $settings : array();
			if (!array_key_exists('analytics_enable', $settings)) {
				$settings['analytics_enable'] = '0';
				update_option(Options::OPTION, $settings);
			}
		}
	}

	public static function purge_data()
	{
		global $wpdb;
		foreach (['listens', 'daily', 'tracks'] as $name) {
			$table = self::table($name);
			// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- the plugin's own analytics tables.
			$wpdb->query($wpdb->prepare('TRUNCATE TABLE %i', $table));
		}
	}

}
