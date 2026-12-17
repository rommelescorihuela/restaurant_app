{{-- Acentos de marca del salón: dorado sobre espresso, sin depender de Tailwind. --}}
<style>
    :root {
        --salon-gold: #c8a45c;
        --salon-espresso: #1a0f0a;
    }

    .fi-sidebar-header {
        border-bottom: 1px solid color-mix(in srgb, var(--salon-gold) 22%, transparent);
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn,
    .fi-sidebar-item.fi-active .fi-sidebar-item-btn {
        background: color-mix(in srgb, var(--salon-gold) 14%, transparent);
        box-shadow: inset 2px 0 0 var(--salon-gold);
    }

    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active .fi-sidebar-item-icon {
        color: var(--salon-gold);
    }

    .fi-topbar {
        border-bottom: 1px solid color-mix(in srgb, var(--salon-gold) 18%, transparent);
    }

    .fi-wi-stats-overview-stat {
        border-radius: 0.9rem;
    }
</style>
