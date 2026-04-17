<?php get_header(); ?>

<main>
    <!-- Hero Section -->
    <section class="relative bg-white py-24 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="relative z-10">
                <span class="text-indigo-600 font-bold tracking-widest uppercase text-xs mb-4 block">Chào mừng đến với Lumina</span>
                <h1 class="text-6xl md:text-8xl font-serif font-bold text-indigo-950 leading-[1.1] mb-8">
                    Khám phá <br> tri thức mới
                </h1>
                <p class="text-slate-500 text-lg max-w-md mb-10 leading-relaxed">
                    Hàng ngàn cuốn sách tuyển chọn thuộc mọi thể loại đang chờ đón bạn. Bắt đầu hành trình đọc sách ngay hôm nay.
                </p>
                <a href="<?php echo get_post_type_archive_link('book'); ?>" class="inline-block px-10 py-5 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-200">
                    Mua sắm ngay
                </a>
            </div>
            <div class="relative">
                <div class="w-full aspect-square bg-indigo-50 rounded-[4rem] flex items-center justify-center p-12">
                    <img src="https://picsum.photos/seed/reading/800/1000" class="rounded-3xl shadow-2xl rotate-3" referrerpolicy="no-referrer">
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Books -->
    <section class="py-24 max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-end mb-12">
            <div>
                <h2 class="text-3xl font-serif font-bold text-indigo-900 mb-2">Sách mới nhất</h2>
                <p class="text-slate-400">Những tựa sách vừa cập bến Lumina</p>
            </div>
            <a href="<?php echo get_post_type_archive_link('book'); ?>" class="text-indigo-600 font-bold hover:underline">Xem tất cả -></a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php
            $query = new WP_Query(['post_type' => 'book', 'posts_per_page' => 4]);
            if ($query->have_posts()):
                while ($query->have_posts()): $query->the_post(); ?>
                    <div class="group bg-white rounded-2xl border border-indigo-50 p-4 hover:shadow-2xl transition-all">
                        <div class="aspect-[3/4] rounded-xl overflow-hidden mb-4 relative">
                            <?php if (has_post_thumbnail()): ?>
                                <?php the_post_thumbnail('medium', ['class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-500']); ?>
                            <?php else: ?>
                                <img src="https://picsum.photos/seed/<?php the_ID(); ?>/400/600" class="w-full h-full object-cover">
                            <?php endif; ?>
                        </div>
                        <h3 class="font-bold text-indigo-900 mb-1 line-clamp-1"><?php the_title(); ?></h3>
                        <p class="text-slate-400 text-sm mb-3">Tác giả: <?php echo get_post_meta(get_the_ID(), 'author', true) ?: 'Ẩn danh'; ?></p>
                        <div class="flex items-center justify-between">
                            <span class="text-indigo-600 font-bold"><?php echo number_format(get_post_meta(get_the_ID(), 'price', true), 0, ',', '.'); ?>đ</span>
                            <a href="<?php the_permalink(); ?>" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                <?php endwhile; wp_reset_postdata();
            endif; ?>
        </div>
    </section>
</main>

<?php get_footer(); ?>
