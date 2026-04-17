<?php
/**
 * Template Name: Giỏ hàng Lumina
 */
get_header(); ?>

<main class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-serif font-bold text-indigo-900 mb-12">Giỏ hàng</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        <div id="cart-items" class="lg:col-span-2 space-y-6">
            <!-- JS render -->
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white p-8 rounded-3xl border border-indigo-50 shadow-sm sticky top-24">
                <h3 class="text-xl font-bold text-indigo-900 mb-6">Tổng cộng</h3>
                <div class="space-y-4 mb-8">
                    <div class="flex justify-between text-slate-500">
                        <span>Tạm tính</span>
                        <span id="subtotal">0đ</span>
                    </div>
                    <div class="border-t border-slate-100 pt-4 flex justify-between text-xl font-bold text-indigo-900">
                        <span>Tổng tiền</span>
                        <span id="total">0đ</span>
                    </div>
                </div>
                <button onclick="alert('Cảm ơn bạn! Tính năng thanh toán đang được bàn giao.')" class="w-full py-4 bg-indigo-600 text-white font-bold rounded-xl hover:bg-indigo-700 transition-all">
                    Thanh toán ngay
                </button>
            </div>
        </div>
    </div>
</main>

<script>
function renderCart() {
    const cart = Cart.get();
    const container = document.getElementById('cart-items');
    
    if (cart.length === 0) {
        container.innerHTML = `<div class="bg-white p-20 rounded-3xl border border-dashed border-indigo-100 text-center"><p class="text-slate-400">Giỏ hàng trống.</p></div>`;
        return;
    }

    container.innerHTML = cart.map(item => `
        <div class="bg-white p-6 rounded-3xl border border-indigo-50 shadow-sm flex items-center gap-6">
            <img src="${item.image}" class="w-20 h-28 object-cover rounded-xl shadow-sm">
            <div class="flex-1">
                <h3 class="font-bold text-indigo-900">${item.title}</h3>
                <div class="flex items-center gap-4 mt-2">
                    <button onclick="changeQty('${item.id}', -1)" class="w-6 h-6 bg-slate-50 border rounded">-</button>
                    <span class="text-sm font-bold">${item.quantity}</span>
                    <button onclick="changeQty('${item.id}', 1)" class="w-6 h-6 bg-slate-50 border rounded">+</button>
                    <button onclick="removeItem('${item.id}')" class="text-red-400 text-xs ml-4">Xóa</button>
                </div>
            </div>
            <p class="font-bold text-indigo-600">${new Intl.NumberFormat('vi-VN').format(item.price * item.quantity)}đ</p>
        </div>
    `).join('');

    const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const formatted = new Intl.NumberFormat('vi-VN').format(subtotal) + 'đ';
    document.getElementById('subtotal').textContent = formatted;
    document.getElementById('total').textContent = formatted;
}

function changeQty(id, delta) {
    const cart = Cart.get();
    const item = cart.find(i => i.id === id);
    if (item) {
        item.quantity += delta;
        if (item.quantity <= 0) return removeItem(id);
        Cart.save(cart);
        renderCart();
    }
}

function removeItem(id) {
    const cart = Cart.get().filter(i => i.id !== id);
    Cart.save(cart);
    renderCart();
}

document.addEventListener('DOMContentLoaded', renderCart);
</script>

<?php get_footer(); ?>
