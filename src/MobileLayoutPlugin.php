<?php

namespace FadilAndrian\FilamentMobileLayout;

use Closure;
use Filament\Contracts\Plugin;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Panel;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\Support\Htmlable;

class MobileLayoutPlugin implements Plugin
{
    /**
     * @var array<int, array<string, mixed>> | Closure | null
     */
    protected array | Closure | null $bottomNavItems = null;

    /**
     * @var array<int, int | string> | int | Closure | null
     */
    protected array | int | Closure | null $fromNavigation = null;

    /**
     * @var array<int, array<string, mixed>> | Closure | null
     */
    protected array | Closure | null $moreSheetItems = null;

    /**
     * @var int | array<string, int> | Closure | null
     */
    protected int | array | Closure | null $moreSheetColumns = null;

    protected string | Closure $moreSheetLayout = 'grid';

    protected bool $showBottomNav = true;

    protected bool $compactTablesOnMobile = true;

    protected bool $hideMobileSidebarToggle = true;

    protected bool $includeProfileInMore = true;

    protected bool $includeLogoutInMore = true;

    protected bool $allowMoreLayoutToggle = true;

    protected bool $hideMobileTopbarUserMenu = true;

    protected bool $showMobileTopbarLogo = true;

    protected bool $hideMobileBreadcrumbs = true;

    protected bool $compactMobileSearch = true;

    protected bool | Closure $showMobileTopbarDate = false;

    protected string | Closure $mobileTopbarDateFormat = 'D, d M Y';

    protected string | Closure | null $mobileTopbarDateLocale = null;

    protected string $bottomNavColorMode = 'auto';

    /**
     * @var array<string, string> | Closure
     */
    protected array | Closure $bottomNavLightColors = [];

    /**
     * @var array<string, string> | Closure
     */
    protected array | Closure $bottomNavDarkColors = [];

    protected string $topbarColorMode = 'auto';

    /**
     * @var array<string, string> | Closure
     */
    protected array | Closure $topbarLightColors = [];

    /**
     * @var array<string, string> | Closure
     */
    protected array | Closure $topbarDarkColors = [];

    protected int $maxAutoBottomNavItems = 4;

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'filament-mobile-layout';
    }

    /**
     * Select which panel navigation items appear in the bottom navbar.
     * Accepts 0-based indices (e.g. [0, 4, 2, 3]), Resource/Page class names,
     * item labels, or an integer count of leading items.
     *
     * @param  array<int, int | string> | int | Closure  $selection
     */
    public function fromNavigation(array | int | Closure $selection): static
    {
        $this->fromNavigation = $selection;

        return $this;
    }

    /**
     * @param  array<int, array<string, mixed>> | Closure  $items
     */
    public function bottomNavItems(array | Closure $items): static
    {
        $this->bottomNavItems = $items;

        return $this;
    }

    /**
     * @param  array<int, array<string, mixed>> | Closure  $items
     */
    public function moreSheetItems(array | Closure $items): static
    {
        $this->moreSheetItems = $items;

        return $this;
    }

    /**
     * @param  int | array<string, int> | Closure  $columns
     */
    public function moreSheetColumns(int | array | Closure $columns): static
    {
        $this->moreSheetColumns = $columns;

        return $this;
    }

    public function moreSheetLayout(string | Closure $layout): static
    {
        $this->moreSheetLayout = $layout;

        return $this;
    }

    public function moreSheetAsList(bool $condition = true): static
    {
        $this->moreSheetLayout = $condition ? 'list' : 'grid';

        return $this;
    }

    public function withoutBottomNav(bool $condition = true): static
    {
        $this->showBottomNav = ! $condition;

        return $this;
    }

    public function withoutCompactTables(bool $condition = true): static
    {
        $this->compactTablesOnMobile = ! $condition;

        return $this;
    }

    public function hideMobileSidebarToggle(bool $condition = true): static
    {
        $this->hideMobileSidebarToggle = $condition;

        return $this;
    }

    public function withoutProfileInMore(bool $condition = true): static
    {
        $this->includeProfileInMore = ! $condition;

        return $this;
    }

    public function withoutLogoutInMore(bool $condition = true): static
    {
        $this->includeLogoutInMore = ! $condition;

        return $this;
    }

    public function withoutMoreLayoutToggle(bool $condition = true): static
    {
        $this->allowMoreLayoutToggle = ! $condition;

        return $this;
    }

    public function hideMobileTopbarUserMenu(bool $condition = true): static
    {
        $this->hideMobileTopbarUserMenu = $condition;

        return $this;
    }

    public function showMobileTopbarLogo(bool $condition = true): static
    {
        $this->showMobileTopbarLogo = $condition;

        return $this;
    }

    public function hideMobileBreadcrumbs(bool $condition = true): static
    {
        $this->hideMobileBreadcrumbs = $condition;

        return $this;
    }

    public function compactMobileSearch(bool $condition = true): static
    {
        $this->compactMobileSearch = $condition;

        return $this;
    }

    public function showMobileTopbarDate(bool | Closure $condition = true): static
    {
        $this->showMobileTopbarDate = $condition;

        return $this;
    }

    public function mobileTopbarDateFormat(string | Closure $format): static
    {
        $this->mobileTopbarDateFormat = $format;

        return $this;
    }

    public function mobileTopbarDateLocale(string | Closure | null $locale): static
    {
        $this->mobileTopbarDateLocale = $locale;

        return $this;
    }

    /**
     * Configure bottom navigation bar color mode ('auto', 'light', 'dark') or custom colors.
     * Supported array keys: 'background', 'border', 'text', 'active'.
     *
     * @param  string | array<string, string> | Closure  $light
     * @param  array<string, string> | Closure  $dark
     */
    public function bottomNavColors(
        string | array | Closure $light = [],
        array | Closure $dark = [],
    ): static {
        if (is_string($light)) {
            $this->bottomNavColorMode = $this->normalizeColorMode($light);

            return $this;
        }

        $this->bottomNavLightColors = $light;

        if ($dark !== []) {
            $this->bottomNavDarkColors = $dark;
        }

        return $this;
    }

    /**
     * Configure mobile topbar color mode ('auto', 'light', 'dark') or custom colors.
     * Supported array keys: 'background', 'border', 'text'.
     *
     * @param  string | array<string, string> | Closure  $light
     * @param  array<string, string> | Closure  $dark
     */
    public function topbarColors(
        string | array | Closure $light = [],
        array | Closure $dark = [],
    ): static {
        if (is_string($light)) {
            $this->topbarColorMode = $this->normalizeColorMode($light);

            return $this;
        }

        $this->topbarLightColors = $light;

        if ($dark !== []) {
            $this->topbarDarkColors = $dark;
        }

        return $this;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getBottomNavItems(): array
    {
        $items = $this->bottomNavItems;

        if ($items instanceof Closure) {
            $items = $items();
        }

        if ($items !== null) {
            return $items;
        }

        $panelItems = $this->collectPanelNavigationItems();
        $selection = $this->fromNavigation instanceof Closure
            ? ($this->fromNavigation)()
            : $this->fromNavigation;

        if ($selection === null) {
            return array_slice($panelItems, 0, $this->maxAutoBottomNavItems);
        }

        if (is_int($selection)) {
            return array_slice($panelItems, 0, max(0, $selection));
        }

        return $this->resolveSelectedNavigationItems($panelItems, $selection);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getMoreSheetItems(): array
    {
        $items = $this->moreSheetItems;

        if ($items instanceof Closure) {
            $items = $items();
        }

        if ($items !== null) {
            return $items;
        }

        $bottomUrls = collect($this->getBottomNavItems())
            ->pluck('url')
            ->filter()
            ->map(fn (string $url): string => $this->normalizeUrl($url))
            ->all();

        $availableItems = collect($this->collectPanelNavigationItems())
            ->reject(fn (array $item): bool => in_array($this->normalizeUrl((string) ($item['url'] ?? '')), $bottomUrls, true))
            ->values();

        if ($this->includeProfileInMore && filament()->hasProfile() && filled($profileUrl = filament()->getProfileUrl())) {
            $normalizedProfileUrl = $this->normalizeUrl($profileUrl);
            $alreadyPresent = $availableItems->contains(
                fn (array $item): bool => $this->normalizeUrl((string) ($item['url'] ?? '')) === $normalizedProfileUrl
            ) || in_array($normalizedProfileUrl, $bottomUrls, true);

            if (! $alreadyPresent) {
                $availableItems->push([
                    'label' => 'Profile',
                    'url' => $profileUrl,
                    'icon' => Heroicon::OutlinedUser,
                    'active' => $this->normalizeUrl(url()->current()) === $normalizedProfileUrl,
                ]);
            }
        }

        return $availableItems->all();
    }

    public function hasBottomNav(): bool
    {
        return $this->showBottomNav;
    }

    public function hasCompactTables(): bool
    {
        return $this->compactTablesOnMobile;
    }

    public function shouldHideMobileSidebarToggle(): bool
    {
        return $this->hideMobileSidebarToggle;
    }

    public function shouldIncludeLogoutInMore(): bool
    {
        return $this->includeLogoutInMore;
    }

    public function shouldAllowMoreLayoutToggle(): bool
    {
        return $this->allowMoreLayoutToggle;
    }

    public function shouldHideMobileTopbarUserMenu(): bool
    {
        return $this->hideMobileTopbarUserMenu;
    }

    public function shouldShowMobileTopbarLogo(): bool
    {
        return $this->showMobileTopbarLogo;
    }

    public function shouldHideMobileBreadcrumbs(): bool
    {
        return $this->hideMobileBreadcrumbs;
    }

    public function shouldCompactMobileSearch(): bool
    {
        return $this->compactMobileSearch;
    }

    public function shouldShowMobileTopbarDate(): bool
    {
        $show = $this->showMobileTopbarDate instanceof Closure
            ? ($this->showMobileTopbarDate)()
            : $this->showMobileTopbarDate;

        return (bool) $show;
    }

    public function getMobileTopbarDateFormat(): string
    {
        $format = $this->mobileTopbarDateFormat instanceof Closure
            ? ($this->mobileTopbarDateFormat)()
            : $this->mobileTopbarDateFormat;

        $format = trim((string) $format);

        return $format !== '' ? $format : 'D, d M Y';
    }

    public function getMobileTopbarDateLocale(): ?string
    {
        $locale = $this->mobileTopbarDateLocale instanceof Closure
            ? ($this->mobileTopbarDateLocale)()
            : $this->mobileTopbarDateLocale;

        $locale = is_string($locale) ? trim($locale) : null;

        return filled($locale) ? $locale : null;
    }

    public function getFormattedMobileTopbarDate(): string
    {
        $locale = $this->getMobileTopbarDateLocale() ?: app()->getLocale();

        return now()->copy()->locale($locale)->translatedFormat($this->getMobileTopbarDateFormat());
    }

    public function getBottomNavColorMode(): string
    {
        if ($this->bottomNavLightColors instanceof Closure) {
            $resolved = ($this->bottomNavLightColors)();

            if (is_string($resolved)) {
                return $this->normalizeColorMode($resolved);
            }
        }

        return $this->normalizeColorMode($this->bottomNavColorMode);
    }

    /**
     * @return array<string, string>
     */
    public function getBottomNavLightColors(): array
    {
        return $this->normalizeNavbarColors($this->bottomNavLightColors, ['background', 'border', 'text', 'active']);
    }

    /**
     * @return array<string, string>
     */
    public function getBottomNavDarkColors(): array
    {
        return $this->normalizeNavbarColors($this->bottomNavDarkColors, ['background', 'border', 'text', 'active']);
    }

    public function getTopbarColorMode(): string
    {
        if ($this->topbarLightColors instanceof Closure) {
            $resolved = ($this->topbarLightColors)();

            if (is_string($resolved)) {
                return $this->normalizeColorMode($resolved);
            }
        }

        return $this->normalizeColorMode($this->topbarColorMode);
    }

    /**
     * @return array<string, string>
     */
    public function getTopbarLightColors(): array
    {
        return $this->normalizeNavbarColors($this->topbarLightColors, ['background', 'border', 'text']);
    }

    /**
     * @return array<string, string>
     */
    public function getTopbarDarkColors(): array
    {
        return $this->normalizeNavbarColors($this->topbarDarkColors, ['background', 'border', 'text']);
    }

    protected function normalizeColorMode(string $mode): string
    {
        return match (strtolower(trim($mode))) {
            'dark' => 'dark',
            'light' => 'light',
            default => 'auto',
        };
    }

    /**
     * @param  array<string, string> | Closure  $colors
     * @param  array<int, string>  $allowedKeys
     * @return array<string, string>
     */
    protected function normalizeNavbarColors(array | Closure $colors, array $allowedKeys): array
    {
        $resolved = $colors instanceof Closure ? $colors() : $colors;

        if (! is_array($resolved)) {
            return [];
        }

        $normalized = [];

        foreach ($allowedKeys as $key) {
            if (! isset($resolved[$key]) || ! is_string($resolved[$key])) {
                continue;
            }

            $value = trim($resolved[$key]);

            if ($value === '' || preg_match('/[;{}<>]/', $value) === 1) {
                continue;
            }

            $normalized[$key] = $value;
        }

        return $normalized;
    }

    public function getMoreSheetLayout(): string
    {
        $layout = $this->moreSheetLayout instanceof Closure
            ? ($this->moreSheetLayout)()
            : $this->moreSheetLayout;

        $normalized = strtolower(trim((string) $layout));

        return match ($normalized) {
            'list' => 'list',
            default => 'grid',
        };
    }

    /**
     * @return array{default: int, sm?: int, md?: int}
     */
    public function getMoreSheetColumns(?string $layout = null): array
    {
        $columns = $this->moreSheetColumns instanceof Closure
            ? ($this->moreSheetColumns)()
            : $this->moreSheetColumns;

        $resolvedLayout = $layout ?? $this->getMoreSheetLayout();
        $defaultCount = $resolvedLayout === 'list' ? 1 : 3;

        if ($columns === null) {
            return ['default' => $defaultCount];
        }

        if (is_int($columns)) {
            return ['default' => max(1, $columns)];
        }

        $resolved = [
            'default' => max(1, (int) ($columns['default'] ?? $defaultCount)),
        ];

        foreach (['sm', 'md'] as $breakpoint) {
            if (isset($columns[$breakpoint])) {
                $resolved[$breakpoint] = max(1, (int) $columns[$breakpoint]);
            }
        }

        return $resolved;
    }

    /**
     * @param  array<int, array<string, mixed>>  $panelItems
     * @param  array<int, int | string>  $selection
     * @return array<int, array<string, mixed>>
     */
    protected function resolveSelectedNavigationItems(array $panelItems, array $selection): array
    {
        $selected = [];
        $seenUrls = [];

        foreach ($selection as $selector) {
            $match = null;

            if (is_int($selector)) {
                $match = $panelItems[$selector] ?? null;
            } elseif (is_string($selector)) {
                if (
                    class_exists($selector) &&
                    method_exists($selector, 'getUrl') &&
                    (! method_exists($selector, 'canAccess') || $selector::canAccess())
                ) {
                    $targetUrl = $this->normalizeUrl((string) $selector::getUrl());

                    $match = collect($panelItems)->first(
                        fn (array $item): bool => $this->normalizeUrl((string) ($item['url'] ?? '')) === $targetUrl
                    );
                } else {
                    $match = collect($panelItems)->first(
                        fn (array $item): bool => strcasecmp((string) ($item['label'] ?? ''), $selector) === 0
                    );
                }
            }

            if ($match === null) {
                continue;
            }

            $normalizedUrl = $this->normalizeUrl((string) ($match['url'] ?? ''));

            if (in_array($normalizedUrl, $seenUrls, true)) {
                continue;
            }

            $seenUrls[] = $normalizedUrl;
            $selected[] = $match;
        }

        return $selected;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    protected function collectPanelNavigationItems(): array
    {
        $collected = [];

        /** @var NavigationGroup $group */
        foreach (filament()->getNavigation() as $group) {
            /** @var NavigationItem $item */
            foreach ($group->getItems() as $item) {
                if (! $item->isVisible()) {
                    continue;
                }

                if (filled($url = $item->getUrl())) {
                    $collected[] = $this->mapNavigationItem($item, $url);
                }

                foreach ($item->getChildItems() as $childItem) {
                    if (! $childItem->isVisible()) {
                        continue;
                    }

                    if (filled($childUrl = $childItem->getUrl())) {
                        $collected[] = $this->mapNavigationItem($childItem, $childUrl);
                    }
                }
            }
        }

        return $collected;
    }

    /**
     * @return array<string, mixed>
     */
    protected function mapNavigationItem(NavigationItem $item, string $url): array
    {
        $label = $item->getLabel();

        if ($label instanceof Htmlable) {
            $label = strip_tags($label->toHtml());
        }

        return [
            'label' => (string) $label,
            'url' => $url,
            'icon' => $item->getIcon() ?? Heroicon::OutlinedDocumentText,
            'active' => $item->isActive(),
        ];
    }

    protected function normalizeUrl(string $url): string
    {
        return rtrim($url, '/');
    }

    public function register(Panel $panel): void
    {
        $panel->renderHook(
            PanelsRenderHook::STYLES_AFTER,
            fn () => view('filament-mobile-layout::styles', [
                'hideMobileTopbarUserMenu' => $this->shouldHideMobileTopbarUserMenu() && $this->hasBottomNav(),
                'showMobileTopbarLogo' => $this->shouldShowMobileTopbarLogo(),
                'hideMobileBreadcrumbs' => $this->shouldHideMobileBreadcrumbs(),
                'compactMobileSearch' => $this->shouldCompactMobileSearch(),
                'showMobileTopbarDate' => $this->shouldShowMobileTopbarDate(),
                'topbarColorMode' => $this->getTopbarColorMode(),
                'topbarLightColors' => $this->getTopbarLightColors(),
                'topbarDarkColors' => $this->getTopbarDarkColors(),
            ]),
        );

        if (defined(PanelsRenderHook::class . '::GLOBAL_SEARCH_BEFORE')) {
            $panel->renderHook(
                constant(PanelsRenderHook::class . '::GLOBAL_SEARCH_BEFORE'),
                fn () => $this->shouldShowMobileTopbarDate()
                    ? view('filament-mobile-layout::topbar-date', [
                        'formattedDate' => $this->getFormattedMobileTopbarDate(),
                    ])
                    : '',
            );
        }

        if (defined(PanelsRenderHook::class . '::GLOBAL_SEARCH_START')) {
            $panel->renderHook(
                constant(PanelsRenderHook::class . '::GLOBAL_SEARCH_START'),
                fn () => $this->shouldCompactMobileSearch()
                    ? view('filament-mobile-layout::topbar-search-trigger')
                    : '',
            );
        }

        if (defined(PanelsRenderHook::class . '::GLOBAL_SEARCH_END')) {
            $panel->renderHook(
                constant(PanelsRenderHook::class . '::GLOBAL_SEARCH_END'),
                fn () => $this->shouldCompactMobileSearch()
                    ? view('filament-mobile-layout::topbar-search-close')
                    : '',
            );
        }

        if (defined(PanelsRenderHook::class . '::BODY_END')) {
            $panel->renderHook(
                constant(PanelsRenderHook::class . '::BODY_END'),
                fn () => $this->shouldCompactMobileSearch()
                    ? view('filament-mobile-layout::topbar-search-script')
                    : '',
            );
        }

        $panel->renderHook(
            PanelsRenderHook::LAYOUT_END,
            fn () => $this->hasBottomNav()
                ? view('filament-mobile-layout::bottom-nav', [
                    'bottomTabs' => $this->getBottomNavItems(),
                    'moreItems' => $this->getMoreSheetItems(),
                    'hideMobileSidebarToggle' => $this->shouldHideMobileSidebarToggle(),
                    'showLogout' => $this->shouldIncludeLogoutInMore(),
                    'allowMoreLayoutToggle' => $this->shouldAllowMoreLayoutToggle(),
                    'moreColumns' => $this->getMoreSheetColumns(),
                    'moreGridColumns' => $this->getMoreSheetColumns('grid'),
                    'moreListColumns' => $this->getMoreSheetColumns('list'),
                    'moreLayout' => $this->getMoreSheetLayout(),
                    'bottomNavColorMode' => $this->getBottomNavColorMode(),
                    'bottomNavLightColors' => $this->getBottomNavLightColors(),
                    'bottomNavDarkColors' => $this->getBottomNavDarkColors(),
                ])
                : '',
        );
    }

    public function boot(Panel $panel): void
    {
        if ($this->hasCompactTables()) {
            Table::configureUsing(function (Table $table): void {
                $table->compactOnMobile();
            });
        }
    }
}
