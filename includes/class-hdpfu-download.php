<?php

namespace htrxuan\hdpfu;

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Serves a customer's uploaded file. Files live in a private folder under random names, and
 * this is the only way to fetch one: shop staff, the logged-in customer who placed the order,
 * or anyone holding the order's own secret key (the link in the customer's emails).
 */
class HDPFU_Download
{

    const META_PATH = '_hdpfu_file';
    const ACTION    = 'hdpfu_file';

    private static $instance = null;

    public static function get_instance()
    {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        add_action('admin_post_' . self::ACTION, array($this, 'handle'));
        add_action('admin_post_nopriv_' . self::ACTION, array($this, 'handle'));
        add_filter('woocommerce_order_item_display_meta_value', array($this, 'link_meta_value'), 10, 3);
    }

    /** Download link for one order line. */
    public static function url(\WC_Order_Item $item)
    {
        $order = $item->get_order();
        return add_query_arg(array(
            'action' => self::ACTION,
            'item'   => $item->get_id(),
            'key'    => $order ? $order->get_order_key() : '',
        ), admin_url('admin-post.php'));
    }

    /** Turn the "Uploaded File" name on an order line into a download link. */
    public function link_meta_value($display_value, $meta, $item)
    {
        if (!$item instanceof \WC_Order_Item || __('Uploaded File', 'hdwebmobile-product-file-upload') !== $meta->key || !$item->get_meta(self::META_PATH)) {
            return $display_value;
        }
        return '<a href="' . esc_url(self::url($item)) . '">' . esc_html(wp_strip_all_tags((string) $display_value)) . '</a>';
    }

    public function handle()
    {
        // phpcs:disable WordPress.Security.NonceVerification.Recommended -- read-only download; access is decided below by capability, order ownership or the order's secret key.
        $item_id = isset($_GET['item']) ? absint($_GET['item']) : 0;
        $key     = isset($_GET['key']) ? sanitize_text_field(wp_unslash($_GET['key'])) : '';
        // phpcs:enable

        $item  = $item_id ? \WC_Order_Factory::get_order_item($item_id) : false;
        $order = $item ? $item->get_order() : false;
        $path  = $item ? (string) $item->get_meta(self::META_PATH) : '';

        $allowed = $order instanceof \WC_Order && (
            current_user_can('manage_woocommerce') || current_user_can('edit_shop_orders')
            || (is_user_logged_in() && $order->get_customer_id() > 0 && (int) $order->get_customer_id() === get_current_user_id())
            || ('' !== $key && $order->key_is_valid($key))
        );
        if (!$allowed || '' === $path) {
            wp_die(esc_html__('You are not allowed to download this file.', 'hdwebmobile-product-file-upload'), '', array('response' => 403));
        }

        $base = realpath(HDPFU_Upload_Handler::base_dir());
        $file = realpath(trailingslashit(HDPFU_Upload_Handler::base_dir()) . $path);
        if (!$base || !$file || 0 !== strpos($file, $base . DIRECTORY_SEPARATOR) || !is_file($file)) {
            wp_die(esc_html__('This file is no longer available.', 'hdwebmobile-product-file-upload'), '', array('response' => 404));
        }

        $type = wp_check_filetype($file);
        $name = preg_replace('/^[a-z0-9]{24}-/', '', basename($file));
        nocache_headers();
        header('Content-Type: ' . ($type['type'] ? $type['type'] : 'application/octet-stream'));
        header('Content-Disposition: attachment; filename="' . sanitize_file_name($name) . '"');
        header('Content-Length: ' . filesize($file));
        header('X-Content-Type-Options: nosniff');
        readfile($file); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_readfile -- streaming a private file.
        exit;
    }
}
