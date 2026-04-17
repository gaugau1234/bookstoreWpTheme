<?php get_header(); ?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <?php while (have_posts()): the_post(); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-start">
            <div class="bg-white p-12 rounded-[3rem] border border-indigo-50 shadow-sm flex items-center justify-center">
                <?php if (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail('large', ['class' => 'max-h-[500px] rounded-2xl shadow-2xl object-contain']); ?>
                <?php else: ?>
                    <img src="https://picsum.photos/seed/<?php the_ID(); ?>/800/1000" class="max-h-[500px] rounded-2xl shadow-2xl" referrerpolicy="no-referrer">
                <?php endif; ?>
            </div>
            <div class="space-y-8">
                <div>
                    <span class="px-4 py-1 bg-indigo-50 text-indigo-600 text-xs font-bold rounded-full uppercase tracking-widest">
                        <?php echo get_the_term_list(get_the_ID(), 'book_cat', '', ', '); ?>
                    </span>
                    <h1 class="text-5xl font-serif font-bold text-indigo-900 mt-4 mb-2"><?php the_title(); ?></h1>
                    <p class="text-xl text-slate-400">Tác giả: <span class="text-indigo-600 font-medium"><?php echo get_post_meta(get_the_ID(), 'author', true); ?></span></p>
                </div>
                <div class="text-3xl font-bold text-indigo-600">
                    <?php echo number_format(get_post_meta(get_the_ID(), 'price', true), 0, ',', '.'); ?>đ
                </div>
                <div class="space-y-4">
                    <h3 class="text-lg font-bold text-indigo-900">Mô tả tác phẩm</h3>
                    <div class="text-slate-500 leading-relaxed text-lg">
                        <?php the_content(); ?>
                    </div>
                </div>
                <div class="flex flex-wrap gap-4 pt-6">
                    <button onclick="Cart.add('<?php the_ID(); ?>', '<?php echo esc_js(get_the_title()); ?>', '<?php echo get_post_meta(get_the_ID(), 'price', true); ?>', '<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>')" class="px-8 py-4 bg-indigo-600 text-white font-bold rounded-2xl hover:bg-indigo-700 transition-all shadow-lg flex items-center gap-2">
                        Thêm vào giỏ hàng
                    </button>
                    <button class="px-8 py-4 bg-white text-indigo-600 font-bold rounded-2xl border border-indigo-100 hover:bg-indigo-50 transition-all">
                        Yêu thích
                    </button>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</main>

<?php get_footer(); ?>
