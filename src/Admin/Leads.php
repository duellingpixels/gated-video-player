<?php
namespace GatedVideoPlayer\Admin;

defined('ABSPATH') || exit;

if (!class_exists('WP_List_Table')) {
    require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
}

class Leads_Table extends \WP_List_Table {

    public function __construct() {
        parent::__construct([
            'singular' => 'lead',
            'plural'   => 'leads',
            'ajax'     => false,
        ]);
    }

    public function get_columns(): array {
        return [
            'cb'          => '<input type="checkbox" />',
            'name'        => __('Name', 'gated-video-player'),
            'email'       => __('Email', 'gated-video-player'),
            'video_title' => __('Video', 'gated-video-player'),
            'created_at'  => __('Date', 'gated-video-player'),
        ];
    }

    public function get_sortable_columns(): array {
        return [
            'name'       => ['name', false],
            'email'      => ['email', false],
            'created_at' => ['created_at', true],
        ];
    }

    public function column_default($item, $column_name): string {
        return esc_html($item[$column_name] ?? '');
    }

    public function column_cb($item): string {
        return sprintf('<input type="checkbox" name="lead_ids[]" value="%d" />', (int) $item['id']);
    }

    public function column_email($item): string {
        return sprintf('<a href="mailto:%1$s">%1$s</a>', esc_html($item['email']));
    }

    public function column_video_title($item): string {
        $title = $item['video_title'] ?: $item['video_url'];
        $url = esc_url($item['video_url']);
        return $url ? sprintf('<a href="%s" target="_blank" rel="noopener">%s</a>', $url, esc_html($title)) : esc_html($title);
    }

    public function column_created_at($item): string {
        return esc_html(wp_date(get_option('date_format') . ' ' . get_option('time_format'), strtotime($item['created_at'])));
    }

    public function get_bulk_actions(): array {
        return [
            'delete' => __('Delete', 'gated-video-player'),
        ];
    }

    public function prepare_items() {
        global $wpdb;
        $table = $wpdb->prefix . 'gvp_leads';

        $per_page = 20;
        $current_page = $this->get_pagenum();
        $offset = ($current_page - 1) * $per_page;

        $orderby_allowed = ['name' => 'name', 'email' => 'email', 'created_at' => 'created_at'];
        $orderby = isset($_GET['orderby'], $orderby_allowed[$_GET['orderby']])
            ? $orderby_allowed[$_GET['orderby']] : 'created_at';
        $order = isset($_GET['order']) && strtoupper($_GET['order']) === 'ASC' ? 'ASC' : 'DESC';

        $conditions = [];
        $params = [];

        if (!empty($_GET['s'])) {
            $search = '%' . $wpdb->esc_like(sanitize_text_field($_GET['s'])) . '%';
            $conditions[] = '(name LIKE %s OR email LIKE %s OR video_title LIKE %s)';
            $params[] = $search;
            $params[] = $search;
            $params[] = $search;
        }

        $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';

        if ($params) {
            $total_items = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$table}{$where}", ...$params));
        } else {
            $total_items = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$table}");
        }

        $query_params = array_merge($params, [$per_page, $offset]);
        $this->items = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$table}{$where} ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d",
                ...$query_params
            ),
            ARRAY_A
        );

        $this->set_pagination_args([
            'total_items' => $total_items,
            'per_page'    => $per_page,
            'total_pages' => ceil($total_items / $per_page),
        ]);

        $this->_column_headers = [
            $this->get_columns(),
            [],
            $this->get_sortable_columns(),
        ];
    }
}

class Leads {
    private const PAGE_SLUG = 'gvp-leads';

    public function add_admin_menu() {
        add_menu_page(
            __('Video Leads', 'gated-video-player'),
            __('Video Leads', 'gated-video-player'),
            'manage_options',
            self::PAGE_SLUG,
            [$this, 'render_page'],
            'dashicons-video-alt3',
            58
        );

        add_submenu_page(
            self::PAGE_SLUG,
            __('Leads', 'gated-video-player'),
            __('Leads', 'gated-video-player'),
            'manage_options',
            self::PAGE_SLUG,
            [$this, 'render_page']
        );

        add_submenu_page(
            self::PAGE_SLUG,
            __('Settings', 'gated-video-player'),
            __('Settings', 'gated-video-player'),
            'manage_options',
            'gvp-settings',
            [new Settings(), 'render_page']
        );
    }

    public function process_bulk_actions() {
        if (!isset($_GET['page']) || $_GET['page'] !== self::PAGE_SLUG) {
            return;
        }

        $action = '';
        if (isset($_GET['action']) && $_GET['action'] !== '-1') {
            $action = sanitize_text_field($_GET['action']);
        } elseif (isset($_GET['action2']) && $_GET['action2'] !== '-1') {
            $action = sanitize_text_field($_GET['action2']);
        }

        if (!$action || empty($_GET['lead_ids'])) {
            return;
        }

        // Only administrators may change leads. The same capability guards the page itself.
        if (!current_user_can('manage_options')) {
            wp_die(
                esc_html__('You are not allowed to delete leads.', 'gated-video-player'),
                '',
                ['response' => 403]
            );
        }

        // 'bulk-leads' is the nonce WP_List_Table prints for a table whose plural is 'leads'.
        check_admin_referer('bulk-leads');

        global $wpdb;
        $table = $wpdb->prefix . 'gvp_leads';
        $ids = array_map('intval', (array) $_GET['lead_ids']);
        $placeholders = implode(',', array_fill(0, count($ids), '%d'));

        if ($action === 'delete') {
            $wpdb->query($wpdb->prepare("DELETE FROM {$table} WHERE id IN ({$placeholders})", ...$ids));
        }

        wp_safe_redirect(remove_query_arg(['action', 'action2', 'lead_ids', '_wpnonce']));
        exit;
    }

    public function render_page() {
        if (!current_user_can('manage_options')) {
            return;
        }

        $table = new Leads_Table();
        $table->prepare_items();

        global $wpdb;
        $db_table = $wpdb->prefix . 'gvp_leads';
        $total = (int) $wpdb->get_var("SELECT COUNT(*) FROM {$db_table}");
        $week_ago = gmdate('Y-m-d H:i:s', strtotime('-7 days'));
        $this_week = (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$db_table} WHERE created_at >= %s", $week_ago));
        ?>
        <div class="wrap">
            <h1 class="wp-heading-inline"><?php esc_html_e('Video Leads', 'gated-video-player'); ?></h1>
            <hr class="wp-header-end">

            <ul class="subsubsub">
                <li>
                    <strong><?php echo esc_html($total); ?></strong> <?php esc_html_e('total', 'gated-video-player'); ?>
                    &nbsp;|&nbsp;
                    <strong><?php echo esc_html($this_week); ?></strong> <?php esc_html_e('this week', 'gated-video-player'); ?>
                </li>
            </ul>

            <form method="get">
                <input type="hidden" name="page" value="<?php echo esc_attr(self::PAGE_SLUG); ?>" />
                <?php
                $table->search_box(__('Search Leads', 'gated-video-player'), 'gvp-lead-search');
                $table->display();
                ?>
            </form>

            <div style="margin-top: 20px;">
                <a href="<?php echo esc_url(wp_nonce_url(admin_url('admin.php?page=gvp-leads&export=csv'), 'gvp_csv_export')); ?>" class="button">
                    <?php esc_html_e('Export CSV', 'gated-video-player'); ?>
                </a>
            </div>
        </div>
        <?php
    }

    public function handle_csv_export() {
        if (!isset($_GET['page']) || $_GET['page'] !== self::PAGE_SLUG || !isset($_GET['export']) || $_GET['export'] !== 'csv') {
            return;
        }

        if (!current_user_can('manage_options')) {
            wp_die(__('Unauthorized', 'gated-video-player'));
        }

        check_admin_referer('gvp_csv_export', '_wpnonce');

        global $wpdb;
        $table = $wpdb->prefix . 'gvp_leads';
        $leads = $wpdb->get_results("SELECT name, email, video_title, video_url, created_at FROM {$table} ORDER BY created_at DESC", ARRAY_A);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=video-leads-' . gmdate('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Name', 'Email', 'Video Title', 'Video URL', 'Date']);

        foreach ($leads as $lead) {
            fputcsv($output, array_map([$this, 'neutralise_csv_cell'], $lead));
        }

        fclose($output);
        exit;
    }

    /**
     * Stop a spreadsheet program from running an exported value as a formula.
     *
     * Names and video titles are typed by visitors. A cell that starts with
     * =, +, -, @, tab or carriage return is treated as a formula by Excel and
     * similar programs, so such cells get a leading single quote, which makes
     * the program show the value as plain text.
     */
    private function neutralise_csv_cell($value): string {
        $value = (string) $value;

        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $value;
        }

        return $value;
    }
}
