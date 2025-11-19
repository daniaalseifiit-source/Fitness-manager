<?php

class FitManager_Admin {

    private $plugin_name;
    private $version;

    public function __construct( $plugin_name, $version ) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
        add_action( 'wp_ajax_approve_request', array( $this, 'approve_request' ) );
        add_action( 'wp_ajax_reject_request', array( $this, 'reject_request' ) );
        add_action( 'wp_ajax_submit_pricing', array( $this, 'submit_pricing' ) );

        add_action( 'init', array( $this, 'add_rewrite_rules' ) );
        add_action( 'template_redirect', array( $this, 'handle_secure_file_access' ) );
    }

    public function add_admin_menu() {
        add_menu_page(
            'FitManager',
            'FitManager',
            'edit_others_posts', // Capability for Editor role
            'fitmanager',
            null,
            'dashicons-universal-access',
            25
        );

        add_submenu_page(
            'fitmanager',
            'درخواست‌های جدید',
            'درخواست‌های جدید',
            'edit_others_posts',
            'fitmanager-new-requests',
            array( $this, 'render_new_requests_page' )
        );
    }

    public function enqueue_styles() {
        wp_enqueue_style( 'tailwindcss-admin', 'https://cdn.tailwindcss.com', array(), null, false );
    }

    public function enqueue_scripts() {
        wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/fitmanager-admin.js', array( 'jquery' ), $this->version, false );
    }

    public function render_new_requests_page() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'fitmanager_requests';
        $requests = $wpdb->get_results( "SELECT * FROM $table_name WHERE status = 'pending' ORDER BY request_date DESC" );
        ?>
        <div class="wrap" style="background-color: #0f172a; color: #fff; padding: 2rem; border-radius: 1rem;">
            <h1 class="text-2xl font-bold mb-6">درخواست‌های جدید</h1>

            <div class="overflow-x-auto rounded-lg border border-gray-700" style="background: rgba(30, 41, 59, 0.5); backdrop-filter: blur(12px);">
                <table class="w-full text-center border-collapse">
                    <thead class="bg-gray-800">
                        <tr>
                            <th class="p-3">نام</th>
                            <th class="p-3">شهر</th>
                            <th class="p-3">اطلاعات تماس</th>
                            <th class="p-3">جزئیات درخواست</th>
                            <th class="p-3">اقدامات</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-700">
                        <?php if ( empty( $requests ) ) : ?>
                            <tr>
                                <td colspan="5" class="p-4">هیچ درخواست جدیدی یافت نشد.</td>
                            </tr>
                        <?php else : ?>
                            <?php foreach ( $requests as $request ) : ?>
                                <tr class="hover:bg-gray-800/50">
                                    <td class="p-3"><?php echo esc_html( $request->name ); ?></td>
                                    <td class="p-3"><?php echo esc_html( $request->city ); ?></td>
                                    <td class="p-3"><?php echo esc_html( $request->email ); ?></td>
                                    <td class="p-3 text-sm">
                                        <strong>سطح:</strong> <?php echo esc_html( $request->fitness_level ); ?><br>
                                        <strong>روزهای تمرین:</strong> <?php echo esc_html( $request->training_days ); ?><br>
                                        <strong>نوع برنامه:</strong> <?php echo esc_html( $request->program_type ); ?><br>
                                        <strong>مدت:</strong> <?php echo esc_html( $request->duration ); ?>
                                    </td>
                                    <td class="p-3">
                                        <button class="approve-request px-4 py-2 rounded-lg bg-success text-white hover:bg-green-600 transition-colors" data-id="<?php echo $request->id; ?>">تایید</button>
                                        <button class="reject-request px-4 py-2 rounded-lg bg-danger text-white hover:bg-red-600 transition-colors mt-2" data-id="<?php echo $request->id; ?>">رد کردن</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pricing Modal -->
        <div id="pricing-modal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-75 flex items-center justify-center z-50" style="backdrop-filter: blur(12px);">
            <div class="bg-gray-800/90 p-8 rounded-2xl border border-gray-700 max-w-md w-full">
                <h2 class="text-2xl font-bold mb-6 text-center">تعیین قیمت و کارت</h2>
                <form id="pricing-form">
                    <input type="hidden" id="request-id-input" name="request_id">
                    <div class="mb-4">
                        <label for="price" class="block text-right mb-2">مبلغ (تومان)</label>
                        <input type="number" id="price" name="price" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none" required>
                    </div>
                    <div class="mb-6">
                        <label for="card-number" class="block text-right mb-2">شماره کارت</label>
                        <input type="text" id="card-number" name="card_number" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none" required>
                    </div>
                    <div class="flex justify-between">
                        <button type="submit" class="px-6 py-2 rounded-lg bg-primary text-gray-900 font-bold hover:scale-105 transition-transform">ثبت</button>
                        <button type="button" id="close-modal" class="px-6 py-2 rounded-lg bg-gray-600 hover:bg-gray-500 transition-colors">انصراف</button>
                    </div>
                </form>
            </div>
        </div>
        <?php
    }

    public function approve_request() {
        if ( ! current_user_can('edit_others_posts') ) {
            wp_send_json_error( 'Unauthorized access.' );
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'fitmanager_requests';
        $request_id = intval( $_POST['request_id'] );

        $wpdb->update(
            $table_name,
            array( 'status' => 'approved' ),
            array( 'id' => $request_id )
        );

        wp_send_json_success();
    }

    public function reject_request() {
        if ( ! current_user_can('edit_others_posts') ) {
            wp_send_json_error( 'Unauthorized access.' );
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'fitmanager_requests';
        $request_id = intval( $_POST['request_id'] );

        $wpdb->update(
            $table_name,
            array( 'status' => 'rejected' ),
            array( 'id' => $request_id )
        );

        wp_send_json_success();
    }

    public function submit_pricing() {
        if ( ! current_user_can('edit_others_posts') ) {
            wp_send_json_error( 'Unauthorized access.' );
        }

        global $wpdb;
        $table_name = $wpdb->prefix . 'fitmanager_requests';
        $request_id = intval( $_POST['request_id'] );
        $price = intval( $_POST['price'] );
        $card_number = sanitize_text_field( $_POST['card_number'] );

        $wpdb->update(
            $table_name,
            array(
                'status' => 'approved',
                'price' => $price,
                'card_number' => $card_number
            ),
            array( 'id' => $request_id )
        );

        wp_send_json_success();
    }

    public function add_rewrite_rules() {
        add_rewrite_rule(
            '^fitmanager-photos/(\d+)/(.+)$',
            'index.php?fitmanager_secure_photo=1&user_id=$matches[1]&file_name=$matches[2]',
            'top'
        );
    }

    public function handle_secure_file_access() {
        if ( get_query_var( 'fitmanager_secure_photo' ) ) {
            if ( ! current_user_can( 'edit_others_posts' ) ) {
                wp_die( '<h1>شما اجازه‌ی دسترسی به این فایل را ندارید.</h1>', 'خطای دسترسی', 403 );
            }

            $user_id = get_query_var( 'user_id' );
            $file_name = get_query_var( 'file_name' );

            $upload_dir = wp_upload_dir();
            $file_path = $upload_dir['basedir'] . '/fitmanager/photos/' . $user_id . '/' . $file_name;

            if ( file_exists( $file_path ) ) {
                $file_type = wp_check_filetype( $file_path );
                header( 'Content-Type: ' . $file_type['type'] );
                readfile( $file_path );
                exit;
            } else {
                status_header( 404 );
                wp_die( '<h1>فایل مورد نظر یافت نشد.</h1>', 'خطای ۴۰۴' );
            }
        }
    }
}
