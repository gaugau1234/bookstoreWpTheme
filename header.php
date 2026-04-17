<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-slate-50 text-slate-900'); ?>>

<nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md border-b border-indigo-100">
    <div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">
        <a href="<?php echo home_url(); ?>" class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
            </svg>
            <span class="text-xl font-serif font-bold tracking-tight text-indigo-900"><?php bloginfo('name'); ?></span>
        </a>
        
        <div class="hidden md:flex items-center gap-8 text-sm font-medium">
            <a href="<?php echo home_url(); ?>" class="hover:text-indigo-600 transition-colors">Trang chủ</a>
            <a href="<?php echo get_post_type_archive_link('book'); ?>" class="hover:text-indigo-600 transition-colors">Cửa hàng</a>
            <form action="<?php echo home_url(); ?>" method="GET" class="relative">
                <input type="hidden" name="post_type" value="book">
                <input type="text" name="s" placeholder="Tìm sách..." class="pl-4 pr-10 py-1.5 rounded-full border border-indigo-100 text-xs focus:ring-2 focus:ring-indigo-500 outline-none w-40">
                <button type="submit" class="absolute right-3 top-1.5 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>
        </div>

        <div class="flex items-center gap-4">
            <a href="<?php echo home_url('/cart'); ?>" class="relative p-2 text-slate-600 hover:text-indigo-600 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span class="cart-count absolute top-0 right-0 bg-indigo-600 text-white text-[10px] font-bold w-4 h-4 flex items-center justify-center rounded-full">0</span>
            </a>
            <?php if (is_user_logged_in()): ?>
                <a href="<?php echo wp_logout_url(home_url()); ?>" class="text-xs text-red-400">Thoát</a>
            <?php else: ?>
                <a href="<?php echo wp_login_url(); ?>" class="text-sm font-bold text-indigo-600">Đăng nhập</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<div class="h-16"></div>
