<?php

declare(strict_types=1);

namespace Skylence\FilamentMegaMenu;

use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Request;
use Livewire\Component;

class MegaMenuSidebar extends Component
{
    public function getMenuItems(): array
    {
        return array_map(
            fn (MegaMenuItem $item): array => $item->toArray(),
            MegaMenuPlugin::get()->getMenuItems()
        );
    }

    public function getLogoIcon(): ?string
    {
        return MegaMenuPlugin::get()->getLogoIcon();
    }

    public function getLogoUrl(): string
    {
        return MegaMenuPlugin::get()->getLogoUrl();
    }

    public function getPanelWidth(): int
    {
        return MegaMenuPlugin::get()->getPanelWidth();
    }

    /**
     * Determine which menu section is active based on current URL.
     */
    public function getActiveSection(): ?string
    {
        $currentPath = Request::path();

        foreach (MegaMenuPlugin::get()->getMenuItems() as $item) {
            // Check if item has a direct URL that matches
            if ($item->getUrl() && $this->urlMatchesPath($item->getUrl(), $currentPath)) {
                return $item->getKey();
            }

            // Check all links in columns
            foreach ($item->getColumns() as $column) {
                foreach ($column->getLinks() as $link) {
                    $linkUrl = $link->getUrl();
                    if ($linkUrl && $linkUrl !== '#' && $this->urlMatchesPath($linkUrl, $currentPath)) {
                        return $item->getKey();
                    }
                }
            }
        }

        return null;
    }

    /**
     * Check if a URL matches the current path.
     */
    protected function urlMatchesPath(string $url, string $currentPath): bool
    {
        // Extract path from URL
        $urlPath = parse_url($url, PHP_URL_PATH) ?? '';
        $urlPath = trim($urlPath, '/');
        $currentPath = trim($currentPath, '/');

        // Skip empty paths
        if ($urlPath === '' || $urlPath === '0') {
            return false;
        }

        // Exact match
        if ($urlPath === $currentPath) {
            return true;
        }

        // Check if current path starts with URL path followed by / (for nested routes)
        // This prevents /app/customers matching /app/customersabc
        return str_starts_with($currentPath, $urlPath . '/');
    }

    public function render(): Factory|View
    {
        return view('filament-mega-menu::sidebar', [
            'menuItems' => $this->getMenuItems(),
            'logoIcon' => $this->getLogoIcon(),
            'logoUrl' => $this->getLogoUrl(),
            'panelWidth' => $this->getPanelWidth(),
            'activeSection' => $this->getActiveSection(),
        ]);
    }
}
