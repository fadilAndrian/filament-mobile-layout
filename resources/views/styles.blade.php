@props([
    'hideMobileTopbarUserMenu' => true,
    'showMobileTopbarLogo' => true,
    'hideMobileBreadcrumbs' => true,
    'compactMobileSearch' => true,
    'showMobileTopbarDate' => false,
    'topbarColorMode' => 'auto',
    'topbarLightColors' => [],
    'topbarDarkColors' => [],
])

@php
    $safeTopbarColor = static function (mixed $colors, string $key): ?string {
        if (! is_array($colors) || ! isset($colors[$key]) || ! is_string($colors[$key])) {
            return null;
        }

        $value = trim($colors[$key]);

        return ($value !== '' && preg_match('/[;{}<>]/', $value) !== 1) ? $value : null;
    };

    $topbarLightBg = $safeTopbarColor($topbarLightColors, 'background');
    $topbarLightBorder = $safeTopbarColor($topbarLightColors, 'border');
    $topbarLightText = $safeTopbarColor($topbarLightColors, 'text');
    $topbarDarkBg = $safeTopbarColor($topbarDarkColors, 'background');
    $topbarDarkBorder = $safeTopbarColor($topbarDarkColors, 'border');
    $topbarDarkText = $safeTopbarColor($topbarDarkColors, 'text');
    $resolvedTopbarColorMode = match (strtolower(trim((string) $topbarColorMode))) {
        'dark' => 'dark',
        'light' => 'light',
        default => 'auto',
    };
    $hasCustomTopbarColors = $topbarLightBg || $topbarLightBorder || $topbarLightText || $topbarDarkBg || $topbarDarkBorder || $topbarDarkText;
@endphp

<style>
    .fi-dropdown-list:has(> .fi-btn) {
        display: flex;
        flex-direction: column;
        gap: 0.375rem;
        padding: 0.375rem;
    }

    .fi-dropdown-list > .fi-btn {
        width: 100%;
        justify-content: flex-start;
    }

    @media (min-width: 1024px) {
        .fm-mobile-direct-action,
        .fm-mobile-more-action,
        .fi-dropdown:has(.fm-mobile-more-action),
        .fm-mobile-bulk-actions,
        .fm-topbar-date,
        .fm-topbar-search-trigger,
        .fm-topbar-search-close {
            display: none !important;
        }
    }

    @media (max-width: 1023px) {
        @if ($hasCustomTopbarColors)
            .fi-topbar {
                @if ($topbarLightBg)
                    --fm-topbar-bg: {{ $topbarLightBg }};
                    background-color: var(--fm-topbar-bg) !important;
                @endif
                @if ($topbarLightBorder)
                    --fm-topbar-border: {{ $topbarLightBorder }};
                    border-bottom: 1px solid var(--fm-topbar-border) !important;
                    box-shadow: none !important;
                    --tw-ring-shadow: 0 0 #0000 !important;
                @endif
                @if ($topbarLightText)
                    --fm-topbar-text: {{ $topbarLightText }};
                    color: var(--fm-topbar-text) !important;
                @endif
            }

            @if ($topbarLightText)
                .fi-topbar .fi-logo,
                .fi-topbar .fm-topbar-date,
                .fi-topbar .fm-topbar-search-trigger,
                .fi-topbar .fm-topbar-search-close,
                .fi-topbar .fi-topbar-database-notifications-btn,
                .fi-topbar .fi-topbar-open-sidebar-btn {
                    color: var(--fm-topbar-text) !important;
                }
            @endif

            .dark .fi-topbar {
                @if ($topbarDarkBg)
                    --fm-topbar-dark-bg: {{ $topbarDarkBg }};
                    background-color: var(--fm-topbar-dark-bg) !important;
                @endif
                @if ($topbarDarkBorder)
                    --fm-topbar-dark-border: {{ $topbarDarkBorder }};
                    border-bottom: 1px solid var(--fm-topbar-dark-border) !important;
                    box-shadow: none !important;
                    --tw-ring-shadow: 0 0 #0000 !important;
                @endif
                @if ($topbarDarkText)
                    --fm-topbar-dark-text: {{ $topbarDarkText }};
                    color: var(--fm-topbar-dark-text) !important;
                @endif
            }

            @if ($topbarDarkText)
                .dark .fi-topbar .fi-logo,
                .dark .fi-topbar .fm-topbar-date,
                .dark .fi-topbar .fm-topbar-search-trigger,
                .dark .fi-topbar .fm-topbar-search-close,
                .dark .fi-topbar .fi-topbar-database-notifications-btn,
                .dark .fi-topbar .fi-topbar-open-sidebar-btn {
                    color: var(--fm-topbar-dark-text) !important;
                }
            @endif
        @endif

        @if ($resolvedTopbarColorMode === 'dark')
            .fi-topbar {
                background-color: var(--fm-topbar-dark-bg, var(--gray-900, #18181b)) !important;
                border-bottom: 1px solid var(--fm-topbar-dark-border, rgba(255, 255, 255, 0.1)) !important;
                box-shadow: none !important;
                --tw-ring-shadow: 0 0 #0000 !important;
                color: var(--fm-topbar-dark-text, var(--color-white, #f9fafb)) !important;
            }

            .fi-topbar .fi-logo,
            .fi-topbar .fm-topbar-date,
            .fi-topbar .fm-topbar-search-trigger,
            .fi-topbar .fm-topbar-search-close,
            .fi-topbar .fi-topbar-database-notifications-btn,
            .fi-topbar .fi-topbar-open-sidebar-btn {
                color: var(--fm-topbar-dark-text, var(--gray-400, #d4d4d8)) !important;
            }

            .fi-topbar .fi-logo {
                color: var(--fm-topbar-dark-text, var(--color-white, #f9fafb)) !important;
            }

            html.fm-topbar-search-open .fi-topbar .fi-global-search-ctn {
                background-color: var(--fm-topbar-dark-bg, var(--gray-900, #18181b)) !important;
            }
        @elseif ($resolvedTopbarColorMode === 'light')
            .fi-topbar,
            .dark .fi-topbar {
                background-color: var(--fm-topbar-bg, var(--color-white, #ffffff)) !important;
                border-bottom: 1px solid var(--fm-topbar-border, var(--gray-200, #e5e7eb)) !important;
                box-shadow: none !important;
                --tw-ring-shadow: 0 0 #0000 !important;
                color: var(--fm-topbar-text, var(--gray-950, #111827)) !important;
            }

            .fi-topbar .fi-logo,
            .dark .fi-topbar .fi-logo {
                color: var(--fm-topbar-text, var(--gray-950, #111827)) !important;
            }

            .fi-topbar .fm-topbar-date,
            .fi-topbar .fm-topbar-search-trigger,
            .fi-topbar .fm-topbar-search-close,
            .fi-topbar .fi-topbar-database-notifications-btn,
            .fi-topbar .fi-topbar-open-sidebar-btn,
            .dark .fi-topbar .fm-topbar-date,
            .dark .fi-topbar .fm-topbar-search-trigger,
            .dark .fi-topbar .fm-topbar-search-close,
            .dark .fi-topbar .fi-topbar-database-notifications-btn,
            .dark .fi-topbar .fi-topbar-open-sidebar-btn {
                color: var(--fm-topbar-text, var(--gray-500, #6b7280)) !important;
            }

            html.fm-topbar-search-open .fi-topbar .fi-global-search-ctn,
            html.dark.fm-topbar-search-open .fi-topbar .fi-global-search-ctn {
                background-color: var(--fm-topbar-bg, var(--color-white, #ffffff)) !important;
            }
        @endif

        @if ($hideMobileTopbarUserMenu)
            .fi-topbar .fi-user-menu {
                display: none !important;
            }
        @endif

        @if ($hideMobileBreadcrumbs)
            .fi-breadcrumbs {
                display: none !important;
            }
        @endif

        @if ($showMobileTopbarLogo)
            .fi-topbar .fi-topbar-start {
                display: flex !important;
                align-items: center;
                min-width: 0;
                flex: 0 1 auto;
                margin-inline-end: 0.75rem;
            }

            .fi-topbar .fi-topbar-collapse-sidebar-btn-ctn {
                display: none !important;
            }

            .fi-topbar .fi-topbar-start > a {
                display: flex;
                align-items: center;
                min-width: 0;
                max-width: 100%;
            }

            .fi-topbar .fi-topbar-start .fi-logo {
                margin-inline-start: 0 !important;
                max-width: 100%;
                min-width: 0;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
                font-size: 1rem;
                line-height: 1.25rem;
            }

            .fi-topbar .fi-topbar-start div.fi-logo:not(:has(> *)):not(.fi-logo-dark) {
                display: block;
            }

            .dark .fi-topbar .fi-topbar-start div.fi-logo.fi-logo-light:not(:has(> *)) {
                display: none;
            }

            .dark .fi-topbar .fi-topbar-start div.fi-logo.fi-logo-dark:not(:has(> *)) {
                display: block;
            }

            .fi-topbar .fi-topbar-start img.fi-logo,
            .fi-topbar .fi-topbar-start .fi-logo svg {
                max-height: 2rem;
                width: auto;
                max-width: 100%;
                object-fit: contain;
            }
        @endif

        @if ($showMobileTopbarLogo || $showMobileTopbarDate || $compactMobileSearch)
            .fi-topbar .fi-topbar-end {
                flex-shrink: 0;
                gap: 0.5rem;
            }
        @endif

        @if ($showMobileTopbarDate)
            .fm-topbar-date {
                font-size: 0.75rem;
                font-weight: 500;
                line-height: 1.25;
                color: #6b7280;
                white-space: nowrap;
                flex-shrink: 0;
            }

            .dark .fm-topbar-date {
                color: #a1a1aa;
            }
        @endif

        @if ($compactMobileSearch)
            .fi-topbar {
                position: relative;
            }

            .fm-topbar-search-trigger,
            .fm-topbar-search-close {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2.25rem;
                height: 2.25rem;
                padding: 0;
                border-radius: 0.5rem;
                border: none;
                background: transparent;
                color: #6b7280;
                cursor: pointer;
                flex-shrink: 0;
                transition: background-color 0.15s ease, color 0.15s ease;
                -webkit-tap-highlight-color: transparent;
            }

            .fm-topbar-search-trigger:is(:hover, :active, :focus-visible),
            .fm-topbar-search-close:is(:hover, :active, :focus-visible) {
                background-color: rgba(107, 114, 128, 0.1);
                color: #111827;
                outline: none;
            }

            .dark .fm-topbar-search-trigger,
            .dark .fm-topbar-search-close {
                color: #a1a1aa;
            }

            .dark .fm-topbar-search-trigger:is(:hover, :active, :focus-visible),
            .dark .fm-topbar-search-close:is(:hover, :active, :focus-visible) {
                background-color: rgba(255, 255, 255, 0.1);
                color: #f4f4f5;
            }

            .fm-topbar-search-trigger svg,
            .fm-topbar-search-close svg {
                width: 1.375rem;
                height: 1.375rem;
            }

            html:not(.fm-topbar-search-open) .fi-topbar .fi-global-search-ctn > .fi-global-search,
            html:not(.fm-topbar-search-open) .fi-topbar .fm-topbar-search-close {
                display: none !important;
            }

            html.fm-topbar-search-open .fi-topbar .fi-global-search-ctn {
                position: absolute !important;
                inset: 0 !important;
                z-index: 40;
                display: flex !important;
                align-items: center;
                gap: 0.5rem;
                padding: 0 1rem;
                background-color: var(--fm-topbar-bg, var(--color-white, #ffffff));
                box-shadow: 0 1px 0 rgba(17, 24, 39, 0.06);
            }

            html.dark.fm-topbar-search-open .fi-topbar .fi-global-search-ctn {
                background-color: var(--fm-topbar-dark-bg, var(--gray-900, #18181b));
                box-shadow: 0 1px 0 rgba(255, 255, 255, 0.08);
            }

            html.fm-topbar-search-open .fi-topbar .fm-topbar-search-trigger {
                display: none !important;
            }

            html.fm-topbar-search-open .fi-topbar .fi-global-search {
                display: block !important;
                flex: 1 1 auto;
                min-width: 0;
                position: static !important;
            }

            html.fm-topbar-search-open .fi-topbar .fi-global-search-field {
                width: 100%;
                min-width: 0;
            }

            html.fm-topbar-search-open .fi-topbar .fi-global-search-results-ctn {
                position: absolute !important;
                top: calc(100% + 0.25rem) !important;
                left: 1rem !important;
                right: 1rem !important;
                inset-inline: 1rem !important;
                width: auto !important;
                max-width: none !important;
                margin-top: 0 !important;
                z-index: 45;
            }
        @endif

        .fi-ta-header-toolbar .fi-ta-actions > .fm-mobile-desktop-bulk-action,
        .fi-ta-header-toolbar .fi-ta-actions > .fi-dropdown:has(> .fi-dropdown-trigger > .fm-mobile-desktop-bulk-action) {
            display: none !important;
        }

        .fi-ta-header-toolbar .fi-ta-actions:has(.fm-mobile-desktop-bulk-action):not(:has(> .fi-btn:not(.fm-mobile-desktop-bulk-action))):not(:has(> .fi-link:not(.fm-mobile-desktop-bulk-action))):not(:has(> .fi-icon-btn:not(.fm-mobile-desktop-bulk-action))) {
            display: none !important;
        }

        .fi-ta-selection-indicator:has(.fm-mobile-bulk-actions) {
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 0.5rem 0.625rem !important;
            margin: 0.75rem 1rem 0 !important;
            padding: 0.875rem 1rem !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 1rem !important;
            background-color: #ffffff !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
        }

        .dark .fi-ta-selection-indicator:has(.fm-mobile-bulk-actions) {
            background-color: rgba(255, 255, 255, 0.04) !important;
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        .fi-ta-selection-indicator:has(.fm-mobile-bulk-actions) > :nth-child(1) {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.8125rem !important;
            font-weight: 700 !important;
            line-height: 1.25 !important;
            white-space: nowrap;
            color: #111827 !important;
        }

        .dark .fi-ta-selection-indicator:has(.fm-mobile-bulk-actions) > :nth-child(1) {
            color: #f9fafb !important;
        }

        .fi-ta-selection-indicator:has(.fm-mobile-bulk-actions) > :nth-child(2) {
            display: contents !important;
        }

        .fi-ta-selection-indicator:has(.fm-mobile-bulk-actions) .fi-ta-selection-indicator-actions-ctn {
            display: inline-flex !important;
            flex-wrap: nowrap;
            align-items: center;
            gap: 0.25rem 0.625rem !important;
            margin: 0 !important;
        }

        .fi-ta-selection-indicator:has(.fm-mobile-bulk-actions) .fi-ta-selection-indicator-actions-ctn .fi-link {
            font-size: 0.8125rem !important;
            font-weight: 500 !important;
            white-space: nowrap;
            color: #374151 !important;
            text-decoration: none !important;
            padding: 0 !important;
        }

        .dark .fi-ta-selection-indicator:has(.fm-mobile-bulk-actions) .fi-ta-selection-indicator-actions-ctn .fi-link {
            color: #d4d4d8 !important;
        }

        .fi-ta-selection-indicator:has(.fm-mobile-bulk-actions) .fm-mobile-bulk-actions {
            flex: 0 0 100%;
            width: 100%;
            display: flex !important;
            flex-direction: column;
            gap: 0.5rem;
            margin-top: 0.125rem;
        }

        .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-start !important;
            gap: 0.625rem !important;
            width: 100% !important;
            min-height: 2.75rem !important;
            padding: 0.625rem 0.875rem !important;
            border-radius: 0.75rem !important;
            border: 1px solid #e5e7eb !important;
            background-color: #ffffff !important;
            color: #111827 !important;
            font-size: 0.9375rem !important;
            font-weight: 600 !important;
            line-height: 1.25 !important;
            box-shadow: none !important;
            --tw-ring-shadow: 0 0 #0000 !important;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn:is(:hover, :active, :focus-visible) {
            background-color: #f9fafb !important;
            border-color: #d1d5db !important;
        }

        .dark .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn {
            background-color: rgba(255, 255, 255, 0.04) !important;
            border-color: rgba(255, 255, 255, 0.12) !important;
            color: #f4f4f5 !important;
        }

        .dark .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn:is(:hover, :active, :focus-visible) {
            background-color: rgba(255, 255, 255, 0.08) !important;
            border-color: rgba(255, 255, 255, 0.2) !important;
        }

        .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn > svg,
        .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn .fi-icon {
            width: 1.125rem !important;
            height: 1.125rem !important;
            flex-shrink: 0 !important;
            color: inherit !important;
        }

        .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn.fm-mobile-bulk-btn-danger,
        .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn.fi-color-danger {
            background-color: #fef2f2 !important;
            border-color: #fecaca !important;
            color: #b91c1c !important;
        }

        .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn.fm-mobile-bulk-btn-danger:is(:hover, :active, :focus-visible),
        .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn.fi-color-danger:is(:hover, :active, :focus-visible) {
            background-color: #fee2e2 !important;
            border-color: #fca5a5 !important;
        }

        .dark .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn.fm-mobile-bulk-btn-danger,
        .dark .fi-ta-selection-indicator .fm-mobile-bulk-actions > .fm-mobile-bulk-btn.fi-color-danger {
            background-color: rgba(239, 68, 68, 0.12) !important;
            border-color: rgba(248, 113, 113, 0.35) !important;
            color: #fca5a5 !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card.fi-selected::before {
            display: none !important;
            content: none !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card.fi-selected > *:first-child {
            box-shadow: none !important;
            --tw-inset-shadow: 0 0 #0000 !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card.fi-selected,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fi-ta-record-checkbox:checked) {
            border-color: #111827 !important;
            background-color: #ffffff;
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card.fi-selected,
        .dark .fi-ta-table > tbody > tr.fm-mobile-card:has(.fi-ta-record-checkbox:checked) {
            border-color: rgba(244, 244, 245, 0.65) !important;
            background-color: rgba(255, 255, 255, 0.07);
        }

        .fi-ta-table:has(tr.fm-mobile-card) {
            display: block !important;
        }

        .fi-ta-table:has(tr.fm-mobile-card) > thead {
            display: block !important;
        }

        .fi-ta-table:has(tr.fm-mobile-card) > thead:not(:has(.fi-ta-table-stacked-header-row)),
        .fi-ta-table:has(tr.fm-mobile-card) > thead > tr:not(.fi-ta-table-stacked-header-row),
        .fi-ta-table:has(tr.fm-mobile-card) > thead > tr > .fi-ta-header-cell,
        .fi-ta-table:has(tr.fm-mobile-card) > thead > tr > .fi-ta-selection-cell {
            display: none !important;
        }

        .fi-ta-table:has(tr.fm-mobile-card) > thead > tr.fi-ta-table-stacked-header-row {
            display: block !important;
        }

        .fi-ta-table:has(tr.fm-mobile-card) > tbody {
            display: grid !important;
            grid-template-columns: minmax(0, 1fr);
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            white-space: normal !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card {
            position: relative;
            display: grid !important;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            align-items: start;
            column-gap: 0.75rem;
            row-gap: 0;
            padding: 1rem !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 1rem;
            background-color: #ffffff;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card {
            background-color: rgba(255, 255, 255, 0.04);
            border-color: rgba(255, 255, 255, 0.1) !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:not(:has(> .fm-slot-title, > .fm-slot-subtitle)) {
            row-gap: 0.75rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-selection-cell {
            position: absolute !important;
            top: 1.0625rem !important;
            left: 0.875rem !important;
            right: auto !important;
            width: auto !important;
            padding: 0 !important;
            z-index: 2;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-selection-cell .fi-ta-record-checkbox {
            margin: 0 !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fi-ta-selection-cell):not(.lg\:fi-visible):not(.xl\:fi-visible):not(.\32xl\:fi-visible) {
            display: block;
            min-width: 0;
            padding: 0;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell .fi-ta-cell-content {
            white-space: normal;
            word-break: break-word;
            font-size: 0.8125rem;
            line-height: 1.35;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge) .fi-ta-text-item {
            font-size: 0.8125rem;
            line-height: 1.35;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-text {
            padding: 0 !important;
            text-align: start !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-title {
            grid-column: 1 / -1;
            grid-row: 1;
            align-self: start;
            font-size: 0.875rem;
            font-weight: 600;
            line-height: 1.35;
            color: #111827;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-title .fi-ta-text-item {
            font-size: 0.875rem;
            font-weight: 600;
            line-height: 1.35;
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-title,
        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-title .fi-ta-text-item {
            color: #f9fafb;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-subtitle {
            grid-column: 1 / -1;
            grid-row: 2;
            margin-top: 0.125rem;
            align-self: start;
            font-size: 0.78125rem;
            line-height: 1.35;
            color: #6b7280;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-subtitle .fi-ta-text-item {
            font-size: 0.78125rem;
            font-weight: 400;
            line-height: 1.35;
            color: #6b7280;
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-subtitle,
        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-subtitle .fi-ta-text-item {
            color: #9ca3af;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell) > .fm-slot-title,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell) > .fm-slot-subtitle {
            padding-left: 2rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell):not(:has(> .fm-slot-title, > .fm-slot-subtitle)) > .fi-ta-cell:not(.fi-ta-selection-cell):first-of-type,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell):not(:has(> .fm-slot-title, > .fm-slot-subtitle)) > .fi-ta-selection-cell + .fi-ta-cell,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fi-ta-selection-cell):not(:has(> .fm-slot-title, > .fm-slot-subtitle)) > :nth-child(1 of .fi-ta-cell:not(.fi-ta-selection-cell):not(.lg\:fi-visible):not(.xl\:fi-visible):not(.\32xl\:fi-visible):not(:has(.fi-ta-actions))) {
            padding-left: 2rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action):not(:has(> .fm-slot-title, > .fm-slot-subtitle)):not(:has(> .fi-ta-selection-cell)) > .fi-ta-cell:nth-child(2):not(:has(.fi-ta-actions)),
        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action):not(:has(> .fm-slot-title, > .fm-slot-subtitle)):has(> .fi-ta-selection-cell) > .fi-ta-cell:nth-child(3):not(:has(.fi-ta-actions)) {
            padding-right: 2rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:not(:has(.fm-mobile-more-action)):has(> .fm-slot-badge) > .fm-slot-title,
        .fi-ta-table > tbody > tr.fm-mobile-card:not(:has(.fm-mobile-more-action)):has(> .fm-slot-badge) > .fm-slot-subtitle {
            padding-right: 6.75rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action):not(:has(> .fm-slot-badge)) > .fm-slot-title,
        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action) > .fm-slot-subtitle {
            padding-right: 2rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action):has(> .fm-slot-badge) > .fm-slot-title {
            padding-right: 7.75rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:not(:has(.fm-mobile-more-action)) > .fm-slot-badge {
            grid-column: 2 / 3;
            grid-row: 1 / span 2;
            justify-self: end;
            align-self: start;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(.fm-mobile-more-action) > .fm-slot-badge {
            position: absolute !important;
            top: 0.9375rem !important;
            right: 2.75rem !important;
            z-index: 1;
            margin-top: 0 !important;
            max-width: 6.5rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-badge .fi-badge {
            border-radius: 9999px;
            font-size: 0.6875rem !important;
            line-height: 1.2 !important;
            padding: 0.1875rem 0.5rem !important;
            white-space: nowrap;
            max-width: 6.5rem;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-title > .fi-ta-cell-label,
        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-subtitle > .fi-ta-cell-label,
        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-badge > .fi-ta-cell-label,
        .fi-ta-table > tbody > tr.fm-mobile-card > .fm-slot-badge[data-fm-label]::before,
        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell > .fi-ta-cell-label:empty {
            display: none !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fm-slot-title, > .fm-slot-subtitle) > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)) {
            margin-top: 0.75rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)) > .fi-ta-cell-label,
        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)):not(:has(> .fi-ta-cell-label))[data-fm-label]::before {
            display: block !important;
            padding-top: 0 !important;
            margin-bottom: 0.2rem;
            font-size: 0.6875rem;
            font-weight: 500;
            line-height: 1.25;
            color: #6b7280;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)):not(:has(> .fi-ta-cell-label))[data-fm-label]::before {
            content: attr(data-fm-label);
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)) > .fi-ta-cell-label,
        .dark .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:not(.fm-slot-title):not(.fm-slot-subtitle):not(.fm-slot-badge):not(.fi-ta-selection-cell):not(:has(.fi-ta-actions)):not(:has(> .fi-ta-cell-label))[data-fm-label]::before {
            color: #9ca3af;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:has(.fi-ta-actions) {
            grid-column: 1 / -1;
            margin-top: 0.25rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card:has(> .fm-slot-title, > .fm-slot-subtitle) > .fi-ta-cell:has(.fi-ta-actions) {
            margin-top: 0.875rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell:has(> .fi-ta-actions):not(:has(> .fi-ta-actions > :not(.fi-dropdown):not(.fm-mobile-overflow-action))) {
            margin-top: 0 !important;
            min-height: 0;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fm-mobile-overflow-action,
        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group) {
            display: none !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) {
            position: absolute !important;
            top: 0.625rem !important;
            right: 0.5rem !important;
            z-index: 2;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) > .fi-dropdown-trigger {
            display: inline-flex;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) > .fi-dropdown-trigger > :is(button, a, .fi-icon-btn, .fm-mobile-more-action) {
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            width: 2rem !important;
            height: 2rem !important;
            min-width: 2rem !important;
            min-height: 2rem !important;
            margin: 0 !important;
            padding: 0 !important;
            border-radius: 0.5rem;
            -webkit-tap-highlight-color: transparent;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) > .fi-dropdown-trigger > :is(button, a, .fi-icon-btn, .fm-mobile-more-action):is(:hover, :active, :focus-visible) {
            background-color: rgba(107, 114, 128, 0.1);
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) > .fi-dropdown-trigger > :is(button, a, .fi-icon-btn, .fm-mobile-more-action):is(:hover, :active, :focus-visible) {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-dropdown:not(.fm-mobile-overflow-action):not(:has(> .fi-dropdown-trigger > .fm-mobile-desktop-group)) > .fi-dropdown-trigger > :is(button, a, .fi-icon-btn, .fm-mobile-more-action) svg {
            width: 1.25rem !important;
            height: 1.25rem !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions:has(> :not(.fi-dropdown):not(.fm-mobile-overflow-action)) {
            display: grid !important;
            grid-template-columns: repeat(auto-fit, minmax(0, 1fr));
            gap: 0.625rem;
            width: 100%;
            justify-content: stretch !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-btn:not(.fm-mobile-overflow-action),
        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-icon-btn:not(.fm-mobile-overflow-action) {
            width: 100%;
            min-height: 2.375rem;
            justify-content: center;
            border-radius: 0.625rem;
            font-size: 0.8125rem;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link:not(.fm-mobile-overflow-action) {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.375rem;
            width: 100%;
            min-height: 2.375rem;
            padding: 0.5rem 0.875rem;
            border-radius: 0.625rem;
            border: 1px solid #d1d5db;
            background-color: #ffffff;
            color: #111827 !important;
            font-size: 0.8125rem;
            font-weight: 600;
            line-height: 1.25;
            text-decoration: none !important;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link:not(.fm-mobile-overflow-action) > .fi-link-label {
            align-self: center;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link:not(.fm-mobile-overflow-action) > svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .dark .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link:not(.fm-mobile-overflow-action) {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.14);
            color: #f3f4f6 !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link:not(.fm-mobile-overflow-action):nth-child(2 of :not(.fi-dropdown):not(.fm-mobile-overflow-action)) {
            background-color: var(--primary-600, var(--color-primary-600, #d97706));
            border-color: var(--primary-600, var(--color-primary-600, #d97706));
            color: #ffffff !important;
        }

        .fi-ta-table > tbody > tr.fm-mobile-card .fi-ta-actions > .fi-link.fi-color-danger:not(.fm-mobile-overflow-action):nth-child(2 of :not(.fi-dropdown):not(.fm-mobile-overflow-action)) {
            background-color: #dc2626;
            border-color: #dc2626;
            color: #ffffff !important;
        }
    }

    @media (max-width: 639px) {
        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell.sm\:fi-visible {
            display: none !important;
        }
    }

    @media (max-width: 767px) {
        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell.md\:fi-visible {
            display: none !important;
        }
    }

    @media (min-width: 640px) and (max-width: 1023px) {
        .fi-ta-table:has(tr.fm-mobile-card) > tbody {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell.sm\:fi-hidden {
            display: none !important;
        }
    }

    @media (min-width: 768px) and (max-width: 1023px) {
        .fi-ta-table > tbody > tr.fm-mobile-card > .fi-ta-cell.md\:fi-hidden {
            display: none !important;
        }
    }
</style>
