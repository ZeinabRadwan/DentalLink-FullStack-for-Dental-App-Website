@extends('admin.layouts.app')

@section('content')
{{-- Theme switcher (clearly labeled mockups) --}}
<div class="flex flex-wrap items-center gap-2 mb-6 glass-card p-3">
    <span class="text-sm font-medium" style="color: var(--steel);">Theme:</span>
    <button type="button" data-theme="ruby" class="theme-btn px-3 py-1.5 rounded-xl text-sm font-medium border-2 transition-all" style="background: rgba(194,14,26,0.15); color: #C20E1A;">1. Warm Ruby</button>
    <button type="button" data-theme="ice" class="theme-btn px-3 py-1.5 rounded-xl text-sm font-medium border-2 transition-all" style="background: rgba(227,235,243,0.9); color: #4A4D4E;">2. Cool Ice</button>
    <button type="button" data-theme="balanced" class="theme-btn px-3 py-1.5 rounded-xl text-sm font-medium border-2 transition-all" style="background: rgba(194,14,26,0.08); color: #C20E1A;">3. Balanced</button>
</div>

{{-- Bubbles (decorative) --}}
<div class="fixed top-24 right-16 w-20 h-20 rounded-full opacity-20 pointer-events-none" style="background: var(--ruby); filter: blur(40px);"></div>
<div class="fixed top-40 right-40 w-16 h-16 rounded-full opacity-15 pointer-events-none" style="background: var(--ice); filter: blur(30px);"></div>
<div class="fixed bottom-32 left-1/4 w-24 h-24 rounded-full opacity-15 pointer-events-none" style="background: linear-gradient(135deg, var(--ruby), var(--ice)); filter: blur(50px);"></div>

{{-- Stat cards (3–4) --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="glass-card p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-16 h-16 rounded-full opacity-10" style="background: var(--ruby); transform: translate(30%, -30%);"></div>
        <p class="text-sm font-medium mb-1" style="color: var(--silver);">Revenue</p>
        <p class="text-2xl font-bold" style="color: var(--steel);">{{ number_format($revenue ?? 0, 2) }} <span class="text-sm font-normal" style="color: var(--silver);">EGP</span></p>
    </div>
    <div class="glass-card p-5 relative overflow-hidden">
        <div class="absolute bottom-0 right-0 w-14 h-14 rounded-full opacity-10" style="background: var(--ruby); transform: translate(20%, 20%);"></div>
        <p class="text-sm font-medium mb-1" style="color: var(--silver);">Orders</p>
        <p class="text-2xl font-bold" style="color: var(--steel);">{{ $ordersCount ?? 0 }}</p>
        @if(($ordersPending ?? 0) > 0)
            <p class="text-xs mt-1" style="color: var(--ruby);">{{ $ordersPending }} pending</p>
        @endif
    </div>
    <div class="glass-card p-5 relative overflow-hidden">
        <div class="absolute top-1/2 right-0 w-12 h-12 rounded-full opacity-10" style="background: var(--ice); transform: translate(40%, -50%);"></div>
        <p class="text-sm font-medium mb-1" style="color: var(--silver);">Products</p>
        <p class="text-2xl font-bold" style="color: var(--steel);">{{ $productsCount ?? 0 }}</p>
    </div>
    <div class="glass-card p-5 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-10 h-10 rounded-full opacity-15" style="background: var(--garnet); transform: translate(25%, -25%);"></div>
        <p class="text-sm font-medium mb-1" style="color: var(--silver);">Quick action</p>
        <a href="{{ route('admin.orders.index') }}" class="btn-primary inline-block mt-1 text-sm">View orders</a>
    </div>
</div>

{{-- Table in glass card --}}
<div class="glass-card overflow-hidden mb-8">
    <div class="p-4 border-b" style="border-color: var(--glass-border);">
        <h2 class="text-lg font-semibold" style="color: var(--steel);">Recent orders</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr style="background: rgba(227,235,243,0.4);">
                    <th class="text-left text-xs font-semibold uppercase tracking-wider py-3 px-4" style="color: var(--silver);">Order</th>
                    <th class="text-left text-xs font-semibold uppercase tracking-wider py-3 px-4" style="color: var(--silver);">Customer</th>
                    <th class="text-left text-xs font-semibold uppercase tracking-wider py-3 px-4" style="color: var(--silver);">Status</th>
                    <th class="text-left text-xs font-semibold uppercase tracking-wider py-3 px-4" style="color: var(--silver);">Total</th>
                    <th class="text-left text-xs font-semibold uppercase tracking-wider py-3 px-4" style="color: var(--silver);">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders ?? [] as $order)
                <tr class="border-t transition-colors hover:bg-white/50" style="border-color: var(--glass-border);">
                    <td class="py-3 px-4 text-sm font-medium" style="color: var(--steel);">{{ $order->order_number }}</td>
                    <td class="py-3 px-4 text-sm" style="color: var(--steel);">{{ $order->user?->name ?? 'Guest' }}</td>
                    <td class="py-3 px-4"><span class="px-2 py-0.5 rounded-lg text-xs font-medium" style="background: rgba(194,14,26,0.12); color: var(--ruby);">{{ $order->status }}</span></td>
                    <td class="py-3 px-4 text-sm font-medium" style="color: var(--steel);">{{ number_format($order->total, 2) }}</td>
                    <td class="py-3 px-4 text-sm" style="color: var(--silver);">{{ $order->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-8 px-4 text-center text-sm" style="color: var(--silver);">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Top products mini card + floating CTA --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="glass-card p-5">
        <h2 class="text-lg font-semibold mb-3" style="color: var(--steel);">Top products</h2>
        <ul class="space-y-2">
            @forelse($topProducts ?? [] as $p)
            <li class="flex items-center gap-2 text-sm flex-wrap" style="color: var(--steel);">
                <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs font-bold shrink-0" style="background: var(--ice); color: var(--ruby);">{{ $loop->iteration }}</span>
                <a href="{{ route('admin.products.show', $p) }}" class="hover:underline font-medium">{{ $p->name }}</a>
                <a href="{{ route('admin.products.edit', $p) }}" class="text-xs opacity-75 hover:opacity-100 hover:underline" style="color: var(--ruby);">Edit</a>
            </li>
            @empty
            <li class="text-sm" style="color: var(--silver);">No products.</li>
            @endforelse
        </ul>
    </div>
</div>

{{-- Floating CTA (bubble style) --}}
<div class="fixed bottom-8 right-8 z-20">
    <a href="{{ route('admin.orders.index') }}" class="flex items-center gap-2 px-5 py-3 rounded-2xl shadow-lg text-white font-semibold text-sm transition-all hover:scale-105 hover:shadow-xl" style="background: linear-gradient(135deg, #C20E1A 0%, #7A0610 100%); box-shadow: 0 8px 24px rgba(194,14,26,0.4);">
        <span aria-hidden="true">&#x1F4D1;</span> View all orders
    </a>
</div>

<script>
(function() {
    var current = document.documentElement.getAttribute('data-dental-theme') || 'balanced';
    function setActive() {
        document.querySelectorAll('.theme-btn').forEach(function(btn) {
            var t = btn.getAttribute('data-theme');
            btn.style.borderColor = t === current ? 'var(--accent)' : 'transparent';
        });
    }
    setActive();
    document.querySelectorAll('.theme-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            current = this.getAttribute('data-theme');
            document.documentElement.setAttribute('data-dental-theme', current);
            setActive();
        });
    });
})();
</script>
@endsection
