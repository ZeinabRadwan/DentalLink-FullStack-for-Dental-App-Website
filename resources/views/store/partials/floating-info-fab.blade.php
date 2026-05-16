@if (isset($floatingContacts) && $floatingContacts->isNotEmpty())
    @php
        $quickContacts = \App\Models\Contact::quickSet($floatingContacts);
        $fabActions = collect([$quickContacts['whatsapp'], $quickContacts['call'], $quickContacts['third']])->filter()->values();
    @endphp
    @if ($fabActions->isNotEmpty())
    <div class="store-contact-fab" id="store-contact-fab" aria-live="polite">
        <div class="store-contact-fab__menu" id="store-contact-fab-menu" role="menu" aria-label="Quick contact" hidden>
            @foreach ($fabActions as $contact)
                <a
                    href="{{ $contact->resolvedHref() }}"
                    class="store-contact-fab__action store-contact-fab__action--{{ $contact->type }}"
                    role="menuitem"
                    title="{{ $contact->label }}"
                    @if ($contact->opensInNewTab()) target="_blank" rel="noopener noreferrer" @endif
                >
                    <span class="store-contact-fab__action-icon">
                        @include('store.partials.contact-icon', ['contact' => $contact])
                    </span>
                    <span class="store-contact-fab__action-label">{{ $contact->label }}</span>
                </a>
            @endforeach
        </div>
        <button
            type="button"
            id="store-contact-fab-toggle"
            class="store-contact-fab__toggle"
            aria-label="Quick contact options"
            aria-expanded="false"
            aria-controls="store-contact-fab-menu"
        >
            <span class="store-contact-fab__toggle-icon store-contact-fab__toggle-icon--open" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
            </span>
            <span class="store-contact-fab__toggle-icon store-contact-fab__toggle-icon--close" aria-hidden="true">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </span>
        </button>
    </div>

    <style>
        .store-contact-fab {
            position: fixed;
            bottom: 1.5rem;
            right: 1.5rem;
            z-index: 45;
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.625rem;
        }
        .store-contact-fab__menu {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 0.5rem;
            margin: 0;
            padding: 0;
            list-style: none;
        }
        .store-contact-fab__menu[hidden] {
            display: none !important;
        }
        .store-contact-fab__menu:not([hidden]) .store-contact-fab__action {
            animation: store-fab-in 0.28s cubic-bezier(0.4, 0, 0.2, 1) backwards;
        }
        .store-contact-fab__menu:not([hidden]) .store-contact-fab__action:nth-child(1) { animation-delay: 0.02s; }
        .store-contact-fab__menu:not([hidden]) .store-contact-fab__action:nth-child(2) { animation-delay: 0.06s; }
        .store-contact-fab__menu:not([hidden]) .store-contact-fab__action:nth-child(3) { animation-delay: 0.1s; }
        @keyframes store-fab-in {
            from { opacity: 0; transform: translateY(8px) scale(0.92); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .store-contact-fab__action {
            display: inline-flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.5rem 0.875rem 0.5rem 0.5rem;
            border-radius: 9999px;
            text-decoration: none;
            color: #1A1A1A;
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.1), 0 0 0 1px rgba(153, 0, 17, 0.05);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            transition: transform 0.2s ease, box-shadow 0.2s ease, color 0.2s ease;
            white-space: nowrap;
        }
        .store-contact-fab__action:hover {
            transform: translateX(-2px);
            color: #990011;
            box-shadow: 0 10px 32px rgba(153, 0, 17, 0.14);
        }
        .store-contact-fab__action-icon {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 9999px;
            color: #fff;
        }
        .store-contact-fab__action--whatsapp .store-contact-fab__action-icon { background: #25D366; }
        .store-contact-fab__action--call .store-contact-fab__action-icon { background: linear-gradient(180deg, #b80015, #990011); }
        .store-contact-fab__action--email .store-contact-fab__action-icon { background: #4A4D4E; }
        .store-contact-fab__action--exam .store-contact-fab__action-icon { background: #6366f1; }
        .store-contact-fab__action-icon .store-contact-icon__img {
            width: 1.25rem;
            height: 1.25rem;
            object-fit: contain;
        }
        .store-contact-fab__action-icon .store-contact-icon__emoji svg {
            display: block;
        }
        .store-contact-fab__action-label {
            font-size: 0.8125rem;
            font-weight: 600;
            padding-right: 0.25rem;
        }
        .store-contact-fab__toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 3.5rem;
            height: 3.5rem;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 9999px;
            background: linear-gradient(180deg, #b80015 0%, #990011 55%, #7a000e 100%);
            color: #fff;
            box-shadow: 0 4px 20px rgba(153, 0, 17, 0.38), 0 2px 8px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease, filter 0.25s ease;
        }
        .store-contact-fab__toggle:hover,
        .store-contact-fab__toggle:focus-visible {
            transform: translateY(-2px) scale(1.04);
            filter: brightness(1.06);
            box-shadow: 0 8px 28px rgba(153, 0, 17, 0.42), 0 0 0 4px rgba(153, 0, 17, 0.12);
        }
        .store-contact-fab.is-open .store-contact-fab__toggle {
            transform: rotate(0deg);
        }
        .store-contact-fab__toggle-icon--close { display: none; }
        .store-contact-fab.is-open .store-contact-fab__toggle-icon--open { display: none; }
        .store-contact-fab.is-open .store-contact-fab__toggle-icon--close { display: block; }
        @media (max-width: 640px) {
            .store-contact-fab {
                bottom: 1rem;
                right: 1rem;
            }
            .store-contact-fab__toggle {
                width: 3.25rem;
                height: 3.25rem;
            }
            .store-contact-fab__action-label {
                max-width: 9rem;
                overflow: hidden;
                text-overflow: ellipsis;
            }
        }
    </style>

    @push('scripts')
    <script>
    (function () {
        var root = document.getElementById('store-contact-fab');
        var menu = document.getElementById('store-contact-fab-menu');
        var btn = document.getElementById('store-contact-fab-toggle');
        if (!root || !menu || !btn) return;

        function setOpen(open) {
            root.classList.toggle('is-open', open);
            menu.hidden = !open;
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        }

        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            setOpen(menu.hidden);
        });

        document.addEventListener('click', function (e) {
            if (!root.contains(e.target)) setOpen(false);
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });
    })();
    </script>
    @endpush
    @endif
@endif
