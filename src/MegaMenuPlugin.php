<?php

declare(strict_types=1);

namespace Skylence\FilamentMegaMenu;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use Livewire\Livewire;

class MegaMenuPlugin implements Plugin
{
    /** @var array<MegaMenuItem> */
    protected array $menuItems = [];

    protected ?string $logoIcon = null;

    protected ?string $logoUrl = null;

    protected int $panelWidth = 900;

    protected bool $renderSidebar = true;

    public static function make(): static
    {
        return new static;
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    public function getId(): string
    {
        return 'mega-menu';
    }

    /**
     * @param  array<MegaMenuItem>  $items
     */
    public function menuItems(array $items): static
    {
        $this->menuItems = $items;

        return $this;
    }

    public function addMenuItem(MegaMenuItem $item): static
    {
        $this->menuItems[] = $item;

        return $this;
    }

    public function logoIcon(string $icon): static
    {
        $this->logoIcon = $icon;

        return $this;
    }

    public function logoUrl(string $url): static
    {
        $this->logoUrl = $url;

        return $this;
    }

    public function panelWidth(int $width): static
    {
        $this->panelWidth = $width;

        return $this;
    }

    public function renderSidebar(bool $render = true): static
    {
        $this->renderSidebar = $render;

        return $this;
    }

    /**
     * @return array<MegaMenuItem>
     */
    public function getMenuItems(): array
    {
        $items = array_filter($this->menuItems, fn (MegaMenuItem $item): bool => $item->isVisible());

        usort($items, fn (MegaMenuItem $a, MegaMenuItem $b): int => $a->getSort() <=> $b->getSort());

        return $items;
    }

    public function getLogoIcon(): ?string
    {
        return $this->logoIcon;
    }

    public function getLogoUrl(): string
    {
        return $this->logoUrl ?? '/';
    }

    public function getPanelWidth(): int
    {
        return $this->panelWidth;
    }

    public function shouldRenderSidebar(): bool
    {
        return $this->renderSidebar;
    }

    public function register(Panel $panel): void
    {
        Livewire::component('mega-menu-sidebar', MegaMenuSidebar::class);
    }

    public function boot(Panel $panel): void
    {
        if ($this->shouldRenderSidebar()) {
            FilamentView::registerRenderHook(
                PanelsRenderHook::BODY_START,
                fn () => auth()->check() ? Blade::render('<livewire:mega-menu-sidebar />') : ''
            );
        }
    }
}
