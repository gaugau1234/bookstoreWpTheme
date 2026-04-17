<?php

function lumina_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
}
add_action('after_setup_theme', 'lumina_setup');

// 1. Đăng ký loại dữ liệu "Sách"
function lumina_register_books() {
    $labels = array(
        'name' => 'Sách',
        'singular_name' => 'Sách',
        'add_new' => 'Thêm sách mới',
        'add_new_item' => 'Thêm sách mới',
        'edit_item' => 'Sửa thông tin sách',
        'all_items' => 'Tất cả sách',
    );
    $args = array(
        'labels' => $labels,
        'public' => true,
        'has_archive' => true,
        'menu_icon' => 'dashicons-book-alt',
        'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
        'rewrite' => array('slug' => 'book'),
        'show_in_rest' => true, // Để dùng được với block editor
    );
    register_post_type('book', $args);

    // Đăng ký Thể loại sách
    register_taxonomy('book_cat', 'book', array(
        'label' => 'Thể loại',
        'hierarchical' => true,
        'show_in_rest' => true,
    ));
}
add_action('init', 'lumina_register_books');

// 1.1 Thêm ô nhập API Key vào Cài đặt chung
function lumina_admin_settings() {
    add_settings_field('gemini_api_key', 'Gemini API Key', 'lumina_api_field_html', 'general');
    register_setting('general', 'gemini_api_key');
}
function lumina_api_field_html() {
    $value = get_option('gemini_api_key', '');
    echo '<input type="password" name="gemini_api_key" value="' . esc_attr($value) . '" class="regular-text">';
    echo '<p class="description">Dán mã API Gemini của bạn vào đây để Trợ lý AI hoạt động.</p>';
}
add_action('admin_init', 'lumina_admin_settings');

// 2. Tích hợp AI Assistant API vào WordPress
add_action('rest_api_init', function () {
    register_rest_route('lumina/v1', '/ai', array(
        'methods' => 'POST',
        'callback' => 'lumina_ai_handler',
        'permission_callback' => '__return_true',
    ));
});

function lumina_ai_handler($request) {
    $params = $request->get_json_params();
    $message = $params['message'] ?? '';
    
    // Gọi Gemini API (Sử dụng API Key từ cấu hình WP)
    $api_key = get_option('gemini_api_key', ''); 
    
    if (empty($api_key)) {
        return new WP_REST_Response(['response' => 'AI hiện chưa được cấu hình API Key.'], 200);
    }

    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $api_key;
    
    $payload = [
        "contents" => [
            ["role" => "user", "parts" => [["text" => "Bạn là trợ lý Lumina Book Store. " . $message]]]
        ]
    ];

    $response = wp_remote_post($url, [
        'body' => json_encode($payload),
        'headers' => ['Content-Type' => 'application/json'],
        'timeout' => 45
    ]);

    if (is_wp_error($response)) {
        return new WP_REST_Response(['response' => 'Lỗi kết nối AI.'], 500);
    }

    $body = json_decode(wp_remote_retrieve_body($response), true);
    $ai_text = $body['candidates'][0]['content']['parts'][0]['text'] ?? "Xin lỗi, tôi không thể trả lời lúc này.";

    return new WP_REST_Response(['response' => $ai_text], 200);
}

// 3. Tạo hộp nhập thông tin Sách (Giá và Tác giả) chuyên nghiệp
function lumina_add_book_metabox() {
    add_meta_box('lumina_book_info', 'Hộp thông tin Sách (Lumina)', 'lumina_book_info_callback', 'book', 'side', 'high');
}
add_action('add_meta_boxes', 'lumina_add_book_metabox');

function lumina_book_info_callback($post) {
    $price = get_post_meta($post->ID, 'price', true);
    $author = get_post_meta($post->ID, 'author', true);
    ?>
    <div style="padding: 10px 0;">
        <label style="font-weight:bold; display:block; margin-bottom:5px;">Giá bán (đ):</label>
        <input type="number" name="book_price" value="<?php echo esc_attr($price); ?>" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ddd;">
        <p class="description">Ví dụ: 85000</p>
    </div>
    <div style="padding: 10px 0;">
        <label style="font-weight:bold; display:block; margin-bottom:5px;">Tác giả:</label>
        <input type="text" name="book_author" value="<?php echo esc_attr($author); ?>" style="width:100%; padding:8px; border-radius:4px; border:1px solid #ddd;">
        <p class="description">Ví dụ: Nguyễn Nhật Ánh</p>
    </div>
    <?php
}

function lumina_save_book_info($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (isset($_POST['book_price'])) update_post_meta($post_id, 'price', sanitize_text_field($_POST['book_price']));
    if (isset($_POST['book_author'])) update_post_meta($post_id, 'author', sanitize_text_field($_POST['book_author']));
}
add_action('save_post', 'lumina_save_book_info');

// 4. Khởi tạo trang Giỏ hàng tự động nếu chưa có
function lumina_create_cart_page() {
    $title = 'Giỏ hàng';
    if (!get_page_by_title($title)) {
        wp_insert_post([
            'post_title' => $title,
            'post_content' => '',
            'post_status' => 'publish',
            'post_type' => 'page',
            'post_name' => 'cart'
        ]);
    }
}
add_action('after_switch_theme', 'lumina_create_cart_page');
