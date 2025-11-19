<?php

class FitManager_Public {

    private $plugin_name;
    private $version;

    public function __construct( $plugin_name, $version ) {
        $this->plugin_name = $plugin_name;
        $this->version = $version;

        add_shortcode( 'fitmanager_request_form', array( $this, 'render_request_form' ) );
        add_action( 'wp_ajax_submit_request_form', array( $this, 'handle_request_form_submission' ) );
        add_action( 'wp_ajax_nopriv_submit_request_form', array( $this, 'handle_request_form_submission' ) );

        add_shortcode( 'fitmanager_complementary_info', array( $this, 'render_complementary_info_form' ) );
        add_action( 'wp_ajax_submit_complementary_info', array( $this, 'handle_complementary_info_submission' ) );
    }

    public function enqueue_styles() {
        wp_enqueue_style( 'vazirmatn', 'https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;700&display=swap', array(), null );
        wp_enqueue_style( 'tailwindcss', 'https://cdn.tailwindcss.com', array(), null, false );
        wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/fitmanager-public.css', array(), $this->version, 'all' );
    }

    public function enqueue_scripts() {
        wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/fitmanager-public.js', array( 'jquery' ), $this->version, false );
        wp_localize_script( $this->plugin_name, 'fitmanager_ajax', array( 'ajax_url' => admin_url( 'admin-ajax.php' ) ) );
    }

    public function render_request_form() {
        if ( ! is_user_logged_in() ) {
            return '<p class="text-center text-red-500">برای ارسال درخواست، لطفا ابتدا وارد شوید.</p>';
        }

        $current_user = wp_get_current_user();
        ob_start();
        ?>
        <div dir="rtl" class="max-w-3xl mx-auto p-8 rounded-2xl" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(12px);">
            <form id="fitmanager-request-form">
                <?php wp_nonce_field( 'fitmanager_request_form_nonce', 'nonce' ); ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-right mb-2">نام و نام خانوادگی</label>
                        <input type="text" id="name" name="name" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none" value="<?php echo esc_attr( $current_user->display_name ); ?>" readonly>
                    </div>
                    <div>
                        <label for="email" class="block text-right mb-2">ایمیل</label>
                        <input type="email" id="email" name="email" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none" value="<?php echo esc_attr( $current_user->user_email ); ?>" readonly>
                    </div>
                    <div>
                        <label for="city" class="block text-right mb-2">شهر</label>
                        <input type="text" id="city" name="city" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none" value="" required>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-right mb-2">سطح آمادگی جسمانی</label>
                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center"><input type="radio" name="fitness_level" value="beginner" class="h-5 w-5 text-primary focus:ring-primary"><span class="mr-3">بدون سابقه تمرین</span></label>
                        <label class="flex items-center"><input type="radio" name="fitness_level" value="amateur" class="h-5 w-5 text-primary focus:ring-primary"><span class="mr-3">اماتور (زیر ۱ سال سابقه)</span></label>
                        <label class="flex items-center"><input type="radio" name="fitness_level" value="advanced" class="h-5 w-5 text-primary focus:ring-primary"><span class="mr-3">پیشرفته (بیشتر از ۱ سال)</span></label>
                        <label class="flex items-center"><input type="radio" name="fitness_level" value="pro" class="h-5 w-5 text-primary focus:ring-primary"><span class="mr-3">حرفه‌ای (مربی/ورزشکار)</span></label>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-right mb-2">تعداد روزهای تمرین در هفته</label>
                    <div class="grid grid-cols-4 gap-3">
                        <?php for ( $i = 1; $i <= 7; $i++ ) : ?>
                            <label class="flex items-center justify-center bg-gray-800/50 p-3 rounded-xl cursor-pointer hover:bg-gray-700">
                                <input type="radio" name="training_days" value="<?php echo $i; ?>" class="h-5 w-5 text-primary focus:ring-primary">
                                <span class="mr-3"><?php echo $i; ?> روز</span>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-right mb-2">نوع برنامه</label>
                    <div class="flex flex-col gap-4">
                        <label class="flex items-center"><input type="radio" name="program_type" value="diet_and_training" class="h-5 w-5 text-primary focus:ring-primary"><span class="mr-3">رژیم غذایی + برنامه تمرینی</span></label>
                        <label class="flex items-center"><input type="radio" name="program_type" value="diet_only" class="h-5 w-5 text-primary focus:ring-primary"><span class="mr-3">رژیم غذایی</span></label>
                        <label class="flex items-center"><input type="radio" name="program_type" value="training_only" class="h-5 w-5 text-primary focus:ring-primary"><span class="mr-3">برنامه تمرینی</span></label>
                    </div>
                </div>

                <div class="mt-6">
                    <label class="block text-right mb-2">مدت برنامه</label>
                    <div class="flex flex-wrap gap-4">
                        <label class="flex items-center"><input type="radio" name="duration" value="4_weeks" class="h-5 w-5 text-primary focus:ring-primary"><span class="mr-3">۴ هفته</span></label>
                        <label class="flex items-center"><input type="radio" name="duration" value="12_weeks" class="h-5 w-5 text-primary focus:ring-primary"><span class="mr-3">۱۲ هفته</span></label>
                    </div>
                </div>

                <div class="mt-8">
                    <button type="submit" class="w-full py-3 rounded-xl bg-primary text-gray-900 font-bold hover:scale-105 transition-transform">ارسال درخواست</button>
                </div>
            </form>
            <div id="request-success-message" class="hidden mt-8 p-6 bg-success/10 border border-success/30 rounded-xl text-center">
                <h3 class="font-bold text-lg">درخواست شما با موفقیت ثبت شد.</h3>
                <p>کارشناسان ما به زودی با شما تماس خواهند گرفت.</p>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function handle_request_form_submission() {
        if ( ! check_ajax_referer( 'fitmanager_request_form_nonce', 'nonce' ) ) {
            wp_send_json_error( 'Invalid nonce.' );
        }

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'You must be logged in to submit a request.' );
        }

        $current_user = wp_get_current_user();
        global $wpdb;
        $table_name = $wpdb->prefix . 'fitmanager_requests';

        $wpdb->insert(
            $table_name,
            array(
                'user_id' => $current_user->ID,
                'name' => sanitize_text_field( $_POST['name'] ),
                'email' => sanitize_email( $_POST['email'] ),
                'city' => sanitize_text_field( $_POST['city'] ),
                'fitness_level' => sanitize_text_field( $_POST['fitness_level'] ),
                'training_days' => intval( $_POST['training_days'] ),
                'program_type' => sanitize_text_field( $_POST['program_type'] ),
                'duration' => sanitize_text_field( $_POST['duration'] ),
                'request_date' => current_time( 'mysql' ),
            )
        );

        wp_send_json_success( 'Request submitted successfully.' );
    }

    public function render_complementary_info_form() {
        if ( ! is_user_logged_in() || ! current_user_can('subscriber') ) {
            return '<p class="text-center text-red-500">شما برای دسترسی به این بخش نیاز به ورود دارید.</p>';
        }

        ob_start();
        ?>
        <div dir="rtl" class="max-w-3xl mx-auto p-8 rounded-2xl" style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(255,255,255,0.1); backdrop-filter: blur(12px);">
            <form id="fitmanager-complementary-form" enctype="multipart/form-data">
                <?php wp_nonce_field( 'fitmanager_complementary_info_nonce', 'nonce' ); ?>

                <h2 class="text-2xl font-bold mb-6 text-center">فرم اطلاعات تکمیلی</h2>

                <!-- Basic Info -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label for="age" class="block text-right mb-2">سن</label>
                        <input type="number" id="age" name="age" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label for="height" class="block text-right mb-2">قد (سانتی‌متر)</label>
                        <input type="number" id="height" name="height" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none">
                    </div>
                    <div>
                        <label for="weight" class="block text-right mb-2">وزن (کیلوگرم)</label>
                        <input type="number" id="weight" name="weight" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none">
                    </div>
                     <div>
                        <label for="blood_type" class="block text-right mb-2">گروه خونی</label>
                        <input type="text" id="blood_type" name="blood_type" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none">
                    </div>
                </div>

                <!-- Body Measurements -->
                <h3 class="text-xl font-bold mb-4 text-center">اندازه‌گیری بدن</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                    <input type="number" name="arm_circumference" placeholder="دور بازو" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none">
                    <input type="number" name="chest_circumference" placeholder="دور سینه" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none">
                    <input type="number" name="hip_circumference" placeholder="دور باسن" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none">
                    <input type="number" name="thigh_circumference" placeholder="دور ران" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none">
                    <input type="number" name="waist_circumference" placeholder="دور کمر" class="w-full bg-gray-900/70 rounded-xl px-4 py-3 border border-gray-700 focus:border-primary focus:outline-none">
                </div>

                <!-- Photo Uploads -->
                <h3 class="text-xl font-bold mb-4 text-center">عکس از سه زاویه</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="photo_front" class="block text-right mb-2">عکس جلو (اولیه)</label>
                        <input type="file" id="photo_front" name="photo_front" accept="image/*" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-gray-900 hover:file:bg-primary/90">
                        <span class="file-size-display text-xs text-gray-500 mt-1"></span>
                    </div>
                    <div>
                        <label for="photo_side" class="block text-right mb-2">عکس پهلو (اولیه)</label>
                        <input type="file" id="photo_side" name="photo_side" accept="image/*" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-gray-900 hover:file:bg-primary/90">
                        <span class="file-size-display text-xs text-gray-500 mt-1"></span>
                    </div>
                    <div>
                        <label for="photo_back" class="block text-right mb-2">عکس پشت (اولیه)</label>
                        <input type="file" id="photo_back" name="photo_back" accept="image/*" class="w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-primary file:text-gray-900 hover:file:bg-primary/90">
                        <span class="file-size-display text-xs text-gray-500 mt-1"></span>
                    </div>
                </div>
                <div class="text-gray-400 text-sm mt-2 text-center">حداکثر حجم هر عکس: ۱ مگابایت | فرمت‌های مجاز: JPG, PNG</div>


                <div class="mt-8">
                    <button type="submit" class="w-full py-3 rounded-xl bg-primary text-gray-900 font-bold hover:scale-105 transition-transform">ثبت اطلاعات</button>
                </div>
            </form>
            <div id="complementary-success-message" class="hidden mt-8 p-6 bg-success/10 border border-success/30 rounded-xl text-center">
                <h3 class="font-bold text-lg">اطلاعات شما با موفقیت ثبت شد.</h3>
            </div>
            <div id="complementary-error-message" class="hidden mt-4 p-4 bg-danger/10 border border-danger/30 rounded-xl text-center"></div>
        </div>
        <?php
        return ob_get_clean();
    }

    public function handle_complementary_info_submission() {
        if ( ! check_ajax_referer( 'fitmanager_complementary_info_nonce', 'nonce' ) ) {
            wp_send_json_error( 'Invalid nonce.' );
        }

        if ( ! is_user_logged_in() || ! current_user_can('subscriber') ) {
            wp_send_json_error( 'Unauthorized access.' );
        }

        // File validation
        $errors = [];
        $allowed_types = ['image/jpeg', 'image/png'];
        $max_size = 1048576; // 1MB

        if ( empty($_FILES['photo_front']) || empty($_FILES['photo_side']) || empty($_FILES['photo_back']) ) {
            $errors[] = 'لطفا هر سه عکس را بارگذاری کنید.';
        }

        $files_to_check = ['photo_front', 'photo_side', 'photo_back'];
        foreach ($files_to_check as $file_key) {
            if (isset($_FILES[$file_key])) {
                $file = $_FILES[$file_key];
                if ( ! in_array($file['type'], $allowed_types) ) {
                    $errors[] = 'فرمت عکس‌ها باید JPG یا PNG باشد.';
                }
                if ( $file['size'] > $max_size ) {
                    $errors[] = 'حجم هر عکس باید کمتر از ۱ مگابایت باشد.';
                }
            }
        }

        if ( ! empty($errors) ) {
            wp_send_json_error( implode('<br>', $errors) );
        }

        // Handle file uploads
        if ( ! function_exists( 'wp_handle_upload' ) ) {
            require_once( ABSPATH . 'wp-admin/includes/file.php' );
        }

        $upload_dir = wp_upload_dir();
        $user_id = get_current_user_id();
        $fitmanager_dir = $upload_dir['basedir'] . '/fitmanager/photos/' . $user_id;
        wp_mkdir_p($fitmanager_dir);

        $uploaded_files = [];
        $upload_overrides = array( 'test_form' => false );

        foreach ($files_to_check as $file_key) {
            $moved_file = wp_handle_upload($_FILES[$file_key], $upload_overrides);
            if ( $moved_file && ! isset($moved_file['error']) ) {

                // Resize image
                $image = wp_get_image_editor( $moved_file['file'] );
                if ( ! is_wp_error( $image ) ) {
                    $image->resize( 1024, 1024, false );
                    $image->save( $moved_file['file'] );
                }

                $uploaded_files[$file_key] = $moved_file['file']; // Store path instead of URL
            } else {
                wp_send_json_error( 'خطا در بارگذاری عکس: ' . $moved_file['error'] );
            }
        }

        // Save data to database
        global $wpdb;
        $table_name = $wpdb->prefix . 'fitmanager_users_complementary';

        $data = array(
            'user_id' => $user_id,
            'age' => intval($_POST['age']),
            'height' => floatval($_POST['height']),
            'weight' => floatval($_POST['weight']),
            'blood_type' => sanitize_text_field($_POST['blood_type']),
            'arm_circumference' => floatval($_POST['arm_circumference']),
            'chest_circumference' => floatval($_POST['chest_circumference']),
            'hip_circumference' => floatval($_POST['hip_circumference']),
            'thigh_circumference' => floatval($_POST['thigh_circumference']),
            'waist_circumference' => floatval($_POST['waist_circumference']),
            'photo_front_url' => $uploaded_files['photo_front'],
            'photo_side_url' => $uploaded_files['photo_side'],
            'photo_back_url' => $uploaded_files['photo_back'],
            'photo_upload_date' => current_time('mysql'),
        );

        $existing_record = $wpdb->get_row( $wpdb->prepare( "SELECT id FROM $table_name WHERE user_id = %d", $user_id ) );

        if ($existing_record) {
            $wpdb->update($table_name, $data, array('user_id' => $user_id));
        } else {
            $wpdb->insert($table_name, $data);
        }

        wp_send_json_success( 'اطلاعات با موفقیت ثبت شد.' );
    }
}
