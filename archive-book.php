<?php get_header(); ?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6 mb-12">
        <div>
            <h1 class="text-4xl font-serif font-bold text-indigo-900 mb-2">Cửa hàng Lumina</h1>
            <p class="text-slate-500">Tìm kiếm cuốn sách hoàn hảo cho bạn.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <?php if (have_posts()): while (have_posts()): the_post(); ?>
            <div class="group bg-white rounded-2xl border border-indigo-50 p-4 hover:shadow-2xl transition-all">
                <div class="aspect-[3/4] rounded-xl overflow-hidden mb-4 relative">
                    <?php if (has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('medium', ['class' => 'w-full h-full object-cover group-hover:scale-110 transition-transform duration-500']); ?>
                    <?php else: ?>
                        <img src="https://picsum.photos/seed/<?php the_ID(); ?>/400/600" class="w-full h-full object-cover">
                    <?php endif; ?>
                </div>
                <h3 class="font-bold text-indigo-900 mb-1 line-clamp-1"><?php the_title(); ?></h3>
                <p class="text-slate-400 text-sm mb-3"><?php echo get_post_meta(get_the_ID(), 'author', true); ?></p>
                <div class="flex items-center justify-between">
                    <span class="text-indigo-600 font-bold"><?php echo number_format(get_post_meta(get_the_ID(), 'price', true), 0, ',', '.'); ?>đ</span>
                    <a href="<?php the_permalink(); ?>" class="p-2 bg-indigo-50 text-indigo-600 rounded-lg hover:bg-indigo-600 hover:text-white transition-colors">
                        Xem chi tiết
                    </a>
                </div>
            </div>
        <?php endwhile; echo paginate_links(); else: ?>
            <p class="col-span-full text-center py-20 text-slate-400">Không tìm thấy sách nào.</p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>
