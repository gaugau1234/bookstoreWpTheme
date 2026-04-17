<footer class="bg-white border-t border-indigo-100 mt-20 py-12">
    <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
        <div class="col-span-1 md:col-span-2">
            <h4 class="text-lg font-serif font-bold text-indigo-900 mb-4"><?php bloginfo('name'); ?></h4>
            <p class="text-slate-500 max-w-sm"><?php bloginfo('description'); ?></p>
        </div>
        <div>
            <h4 class="font-bold text-indigo-900 mb-4">Liên kết</h4>
            <?php wp_nav_menu(['theme_location' => 'footer-menu', 'container' => false, 'menu_class' => 'space-y-2 text-slate-500 text-sm']); ?>
        </div>
        <div>
            <h4 class="font-bold text-indigo-900 mb-4">Theo dõi</h4>
            <div class="flex gap-4">
                <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors">Facebook</a>
                <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors">Instagram</a>
            </div>
        </div>
    </div>
</footer>

<!-- AI Assistant UI -->
<div id="ai-chat-container" class="fixed bottom-6 right-6 z-[100]">
    <button onclick="toggleAIChat()" class="w-14 h-14 bg-indigo-600 text-white rounded-full shadow-2xl flex items-center justify-center hover:bg-indigo-700 transition-all hover:scale-110">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
    </button>
    <div id="ai-chat-window" class="hidden absolute bottom-20 right-0 w-80 md:w-96 bg-white rounded-3xl shadow-2xl border border-indigo-50 overflow-hidden flex flex-col">
        <div class="bg-indigo-600 p-4 text-white flex justify-between items-center">
            <span class="font-bold">Lumina Assistant</span>
            <button onclick="toggleAIChat()" class="hover:bg-white/10 p-1 rounded-lg">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
        <div id="ai-messages" class="h-80 overflow-y-auto p-4 space-y-4 bg-slate-50/50">
            <div class="flex gap-2">
                <div class="bg-white p-3 rounded-2xl rounded-tl-none shadow-sm text-sm text-slate-600 border border-indigo-50">
                    Chào bạn! Tôi là trợ lý AI trên WordPress. Tôi có thể giúp gì cho bạn?
                </div>
            </div>
        </div>
        <form onsubmit="sendAIMessage(event)" class="p-4 bg-white border-t border-indigo-50 flex gap-2">
            <input type="text" id="ai-input" placeholder="Hỏi tôi về sách..." class="flex-1 px-4 py-2 rounded-xl border border-indigo-100 focus:ring-2 focus:ring-indigo-500 outline-none text-sm">
            <button type="submit" class="p-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
            </button>
        </form>
    </div>
</div>

<script>
// --- GIỎ HÀNG LOGIC ---
const Cart = {
    get() { return JSON.parse(localStorage.getItem('lumina_cart') || '[]'); },
    save(cart) { 
        localStorage.setItem('lumina_cart', JSON.stringify(cart));
        this.updateBadge();
    },
    add(id, title, price, image) {
        const cart = this.get();
        const existing = cart.find(item => item.id === id);
        if (existing) {
            existing.quantity += 1;
        } else {
            cart.push({ id, title, price, image, quantity: 1 });
        }
        this.save(cart);
        alert('Đã thêm sản phẩm vào giỏ!');
    },
    updateBadge() {
        const badges = document.querySelectorAll('.cart-count');
        const count = this.get().reduce((sum, item) => sum + item.quantity, 0);
        badges.forEach(b => b.textContent = count);
    }
};
document.addEventListener('DOMContentLoaded', () => Cart.updateBadge());

// --- AI CHAT LOGIC ---
function toggleAIChat() {
    document.getElementById('ai-chat-window').classList.toggle('hidden');
}

async function sendAIMessage(e) {
    e.preventDefault();
    const input = document.getElementById('ai-input');
    const message = input.value.trim();
    if (!message) return;
    
    appendMessage('user', message);
    input.value = '';

    try {
        const response = await fetch('<?php echo get_rest_url(null, 'lumina/v1/ai'); ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ message: message })
        });
        const data = await response.json();
        appendMessage('ai', data.response);
    } catch (err) {
        appendMessage('ai', 'Xin lỗi, có lỗi xảy ra khi kết nối.');
    }
}

function appendMessage(role, text) {
    const container = document.getElementById('ai-messages');
    const div = document.createElement('div');
    div.className = role === 'user' ? 'flex justify-end' : 'flex gap-2';
    const contentClass = role === 'user' 
        ? 'bg-indigo-600 text-white p-3 rounded-2xl rounded-tr-none shadow-md text-sm'
        : 'bg-white p-3 rounded-2xl rounded-tl-none shadow-sm text-sm text-slate-600 border border-indigo-50';
    div.innerHTML = `<div class="${contentClass}">${text}</div>`;
    container.appendChild(div);
    container.scrollTop = container.scrollHeight;
}
</script>

<?php wp_footer(); ?>
</body>
</html>
