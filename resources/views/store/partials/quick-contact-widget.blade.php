@if (isset($floatingContacts) && $floatingContacts->isNotEmpty())
    @php
        $quickContacts = \App\Models\Contact::quickSet($floatingContacts);
        $today = now()->format('Y-m-d');
    @endphp
    <aside class="store-quick-contact" aria-label="Quick contact">
        <div class="store-quick-contact__panel">
            <div class="store-quick-contact__date">
                <label for="store-quick-contact-date" class="store-quick-contact__date-label">Today</label>
                <input
                    type="date"
                    id="store-quick-contact-date"
                    class="store-quick-contact__date-input"
                    value="{{ $today }}"
                    aria-label="Select date"
                >
                <p class="store-quick-contact__date-display" id="store-quick-contact-date-display" aria-live="polite"></p>
            </div>

            <p class="store-quick-contact__heading">Quick contact</p>
            <div class="store-quick-contact__actions">
                @if ($quickContacts['whatsapp'])
                    <a
                        href="{{ $quickContacts['whatsapp']->resolvedHref() }}"
                        class="store-quick-contact__btn store-quick-contact__btn--whatsapp"
                        title="{{ $quickContacts['whatsapp']->label }}"
                        @if ($quickContacts['whatsapp']->opensInNewTab()) target="_blank" rel="noopener noreferrer" @endif
                    >
                        <span class="store-quick-contact__btn-icon">@include('store.partials.contact-icon', ['contact' => $quickContacts['whatsapp']])</span>
                        <span class="store-quick-contact__btn-text">WhatsApp</span>
                    </a>
                @endif
                @if ($quickContacts['call'])
                    <a
                        href="{{ $quickContacts['call']->resolvedHref() }}"
                        class="store-quick-contact__btn store-quick-contact__btn--call"
                        title="{{ $quickContacts['call']->label }}"
                    >
                        <span class="store-quick-contact__btn-icon">@include('store.partials.contact-icon', ['contact' => $quickContacts['call']])</span>
                        <span class="store-quick-contact__btn-text">Call</span>
                    </a>
                @endif
                @if ($quickContacts['third'])
                    <a
                        href="{{ $quickContacts['third']->resolvedHref() }}"
                        class="store-quick-contact__btn store-quick-contact__btn--{{ $quickContacts['third']->type }}"
                        title="{{ $quickContacts['third']->label }}"
                        @if ($quickContacts['third']->opensInNewTab()) target="_blank" rel="noopener noreferrer" @endif
                    >
                        <span class="store-quick-contact__btn-icon">@include('store.partials.contact-icon', ['contact' => $quickContacts['third']])</span>
                        <span class="store-quick-contact__btn-text">{{ $quickContacts['third']->label }}</span>
                    </a>
                @endif
            </div>
        </div>
    </aside>

    @once
        @push('styles')
        <style>
            .store-quick-contact {
                position: sticky;
                top: 5.5rem;
                z-index: 2;
                align-self: start;
            }
            .store-quick-contact__panel {
                padding: 1rem;
                border-radius: 1rem;
                background: rgba(255, 255, 255, 0.92);
                backdrop-filter: blur(16px) saturate(1.2);
                -webkit-backdrop-filter: blur(16px) saturate(1.2);
                border: 1px solid rgba(255, 255, 255, 0.95);
                box-shadow:
                    0 4px 28px rgba(153, 0, 17, 0.06),
                    0 0 0 1px rgba(153, 0, 17, 0.04);
            }
            .store-quick-contact__date {
                margin-bottom: 0.875rem;
                padding-bottom: 0.875rem;
                border-bottom: 1px solid rgba(153, 0, 17, 0.08);
            }
            .store-quick-contact__date-label {
                display: block;
                margin: 0 0 0.375rem;
                font-size: 0.6875rem;
                font-weight: 600;
                letter-spacing: 0.06em;
                text-transform: uppercase;
                color: #990011;
            }
            .store-quick-contact__date-input {
                width: 100%;
                padding: 0.5rem 0.625rem;
                font-family: inherit;
                font-size: 0.8125rem;
                font-weight: 500;
                color: #1A1A1A;
                border: 1px solid rgba(153, 0, 17, 0.12);
                border-radius: 0.5rem;
                background: #fff;
                outline: none;
                transition: border-color 0.2s ease, box-shadow 0.2s ease;
            }
            .store-quick-contact__date-input:focus {
                border-color: rgba(153, 0, 17, 0.35);
                box-shadow: 0 0 0 3px rgba(153, 0, 17, 0.1);
            }
            .store-quick-contact__date-display {
                margin: 0.5rem 0 0;
                font-size: 0.75rem;
                font-weight: 500;
                color: #6b7280;
                line-height: 1.35;
            }
            .store-quick-contact__heading {
                margin: 0 0 0.625rem;
                font-size: 0.8125rem;
                font-weight: 700;
                color: #1A1A1A;
            }
            .store-quick-contact__actions {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
            }
            .store-quick-contact__btn {
                display: flex;
                align-items: center;
                gap: 0.625rem;
                padding: 0.5rem 0.75rem;
                border-radius: 0.625rem;
                text-decoration: none;
                color: #1A1A1A;
                background: rgba(255, 255, 255, 0.8);
                border: 1px solid rgba(0, 0, 0, 0.06);
                transition: background 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
            }
            .store-quick-contact__btn:hover {
                transform: translateX(2px);
                color: #990011;
                background: rgba(153, 0, 17, 0.06);
                border-color: rgba(153, 0, 17, 0.15);
            }
            .store-quick-contact__btn-icon {
                flex-shrink: 0;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2rem;
                height: 2rem;
                border-radius: 9999px;
                color: #fff;
            }
            .store-quick-contact__btn--whatsapp .store-quick-contact__btn-icon { background: #25D366; }
            .store-quick-contact__btn--call .store-quick-contact__btn-icon { background: linear-gradient(180deg, #b80015, #990011); }
            .store-quick-contact__btn--email .store-quick-contact__btn-icon { background: #4A4D4E; }
            .store-quick-contact__btn--exam .store-quick-contact__btn-icon { background: #6366f1; }
            .store-quick-contact__btn--support .store-quick-contact__btn-icon { background: #64748b; }
            .store-quick-contact__btn-icon .store-contact-icon__img {
                width: 1rem;
                height: 1rem;
                object-fit: contain;
            }
            .store-quick-contact__btn-icon .store-contact-icon__emoji svg {
                display: block;
            }
            .store-quick-contact__btn-text {
                font-size: 0.8125rem;
                font-weight: 600;
                min-width: 0;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }
            @media (max-width: 1023px) {
                .store-quick-contact {
                    position: static;
                    margin-bottom: 0.25rem;
                }
                .store-quick-contact__actions {
                    flex-direction: row;
                    flex-wrap: wrap;
                }
                .store-quick-contact__btn {
                    flex: 1 1 calc(50% - 0.25rem);
                    min-width: 8.5rem;
                }
                .store-quick-contact__date {
                    display: grid;
                    grid-template-columns: 1fr 1fr;
                    gap: 0.75rem;
                    align-items: end;
                }
                .store-quick-contact__date-display {
                    grid-column: 1 / -1;
                    margin-top: 0;
                }
            }
        </style>
        @endpush

        @push('scripts')
        <script>
        (function () {
            var input = document.getElementById('store-quick-contact-date');
            var display = document.getElementById('store-quick-contact-date-display');
            if (!input || !display) return;

            function formatDate(value) {
                if (!value) return '';
                var parts = value.split('-');
                if (parts.length !== 3) return value;
                var d = new Date(parts[0], parts[1] - 1, parts[2]);
                if (isNaN(d.getTime())) return value;
                return d.toLocaleDateString(undefined, {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            }

            function update() {
                display.textContent = formatDate(input.value);
            }

            input.addEventListener('change', update);
            update();
        })();
        </script>
        @endpush
    @endonce
@endif
