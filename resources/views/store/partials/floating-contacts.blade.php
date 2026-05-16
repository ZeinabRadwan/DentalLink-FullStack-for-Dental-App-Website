@if(isset($floatingContacts) && $floatingContacts->isNotEmpty())
<div id="floating-contacts" class="fixed bottom-6 right-6 z-40 flex flex-col items-end gap-2">
    <div id="floating-contacts-menu" class="hidden flex-col gap-2 mb-2">
        @foreach($floatingContacts as $contact)
            @php
                $href = $contact->link ?? '#';
                if ($contact->type === 'call' && $contact->link && !preg_match('/^tel:/', $contact->link)) {
                    $href = 'tel:' . preg_replace('/\s+/', '', $contact->link);
                }
                if ($contact->type === 'email' && $contact->link && !preg_match('/^mailto:/', $contact->link)) {
                    $href = 'mailto:' . $contact->link;
                }
            @endphp
            <a href="{{ $href }}" target="_blank" rel="noopener" class="flex items-center gap-2 px-3 py-2.5 bg-white rounded-lg shadow-lg border border-slate-200 hover:bg-slate-50 min-w-[140px] text-slate-800 text-sm">
                @if($contact->icon)
                    <img src="{{ asset($contact->icon) }}" alt="" class="h-5 w-5 object-contain shrink-0">
                @else
                    <span class="floating-contact-emoji h-5 w-5 flex items-center justify-center shrink-0">
                        @switch($contact->type)
                            @case('whatsapp') &#x1F4AC; @break
                            @case('call') &#x260E; @break
                            @case('email') &#x2709; @break
                            @case('exam') &#x1F4C5; @break
                            @default &#x1F4E2;
                        @endswitch
                    </span>
                @endif
                <span>{{ $contact->label }}</span>
            </a>
        @endforeach
    </div>
    <button type="button" id="floating-contacts-toggle" class="w-14 h-14 rounded-full bg-slate-800 text-white shadow-lg hover:bg-slate-700 flex items-center justify-center text-2xl transition-transform focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-slate-500" aria-label="Contact options">
        &#x1F4E9;
    </button>
</div>
<style>
    #floating-contacts-menu.open { display: flex !important; }
    @media (min-width: 768px) {
        #floating-contacts:hover #floating-contacts-menu { display: flex !important; }
    }
</style>
<script>
(function() {
    var wrap = document.getElementById('floating-contacts');
    var menu = document.getElementById('floating-contacts-menu');
    var btn = document.getElementById('floating-contacts-toggle');
    if (!wrap || !menu || !btn) return;
    function open() { menu.classList.add('open'); }
    function close() { menu.classList.remove('open'); }
    function toggle() { menu.classList.toggle('open'); }
    btn.addEventListener('click', function(e) { e.stopPropagation(); toggle(); });
    document.addEventListener('click', function() { close(); });
    wrap.addEventListener('click', function(e) { e.stopPropagation(); });
})();
</script>
@endif
