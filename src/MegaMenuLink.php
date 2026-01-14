<?php

declare(strict_types=1);

namespace Skylence\FilamentMegaMenu;

class MegaMenuLink
{
    protected string $url;

    protected ?string $icon = null;

    protected ?string $badge = null;

    protected ?string $badgeColor = null;

    protected bool $isActive = false;

    protected ?\Closure $isActiveUsing = null;

    protected ?\Closure $isVisibleUsing = null;

    protected ?\Closure $isDisabledUsing = null;

    public static function make(string $label): static
    {
        return new static($label);
    }

    public function __construct(protected string $label) {}

    public function url(string $url): static
    {
        $this->url = $url;

        return $this;
    }

    public function route(string $name, array $parameters = []): static
    {
        $this->url = route($name, $parameters);

        return $this;
    }

    public function resource(string $resource, string $page = 'index'): static
    {
        $this->url = $resource::getUrl($page);

        return $this;
    }

    public function icon(string $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

    public function badge(string $badge, ?string $color = null): static
    {
        $this->badge = $badge;
        $this->badgeColor = $color;

        return $this;
    }

    public function isActiveWhen(\Closure $callback): static
    {
        $this->isActiveUsing = $callback;

        return $this;
    }

    public function visible(\Closure $callback): static
    {
        $this->isVisibleUsing = $callback;

        return $this;
    }

    public function disabled(\Closure $callback): static
    {
        $this->isDisabledUsing = $callback;

        return $this;
    }

    public function getLabel(): string
    {
        return $this->label;
    }

    public function getUrl(): string
    {
        return $this->url ?? '#';
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getBadge(): ?string
    {
        return $this->badge;
    }

    public function getBadgeColor(): ?string
    {
        return $this->badgeColor;
    }

    public function isActive(): bool
    {
        if ($this->isActiveUsing instanceof \Closure) {
            return call_user_func($this->isActiveUsing);
        }

        return request()->url() === $this->getUrl();
    }

    public function isVisible(): bool
    {
        if ($this->isVisibleUsing instanceof \Closure) {
            return call_user_func($this->isVisibleUsing);
        }

        return true;
    }

    public function isDisabled(): bool
    {
        if ($this->isDisabledUsing instanceof \Closure) {
            return call_user_func($this->isDisabledUsing);
        }

        $url = $this->url ?? '';

        return in_array($url, ['', '#'], true);
    }

    public function toArray(): array
    {
        return [
            'label' => $this->getLabel(),
            'url' => $this->getUrl(),
            'icon' => $this->getIcon(),
            'badge' => $this->getBadge(),
            'badgeColor' => $this->getBadgeColor(),
            'isActive' => $this->isActive(),
            'isDisabled' => $this->isDisabled(),
        ];
    }
}
