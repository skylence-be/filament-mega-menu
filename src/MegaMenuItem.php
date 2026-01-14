<?php

declare(strict_types=1);

namespace Skylence\FilamentMegaMenu;

class MegaMenuItem
{
    protected string $label;

    protected string $icon;

    protected ?string $url = null;

    /** @var array<MegaMenuColumn> */
    protected array $columns = [];

    protected int $sort = 0;

    protected ?\Closure $isVisibleUsing = null;

    public static function make(string $key): static
    {
        return new static($key);
    }

    public function __construct(protected string $key) {}

    public function label(string $label): static
    {
        $this->label = $label;

        return $this;
    }

    public function icon(string $icon): static
    {
        $this->icon = $icon;

        return $this;
    }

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

    /**
     * @param  array<MegaMenuColumn>  $columns
     */
    public function columns(array $columns): static
    {
        $this->columns = $columns;

        return $this;
    }

    public function sort(int $sort): static
    {
        $this->sort = $sort;

        return $this;
    }

    public function visible(\Closure $callback): static
    {
        $this->isVisibleUsing = $callback;

        return $this;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getLabel(): string
    {
        return $this->label ?? str($this->key)->title()->toString();
    }

    public function getIcon(): string
    {
        return $this->icon ?? 'heroicon-o-squares-2x2';
    }

    public function getUrl(): ?string
    {
        return $this->url;
    }

    /**
     * @return array<MegaMenuColumn>
     */
    public function getColumns(): array
    {
        return array_filter($this->columns, fn (MegaMenuColumn $column): bool => $column->isVisible());
    }

    public function hasColumns(): bool
    {
        return count($this->getColumns()) > 0;
    }

    public function getSort(): int
    {
        return $this->sort;
    }

    public function isVisible(): bool
    {
        if ($this->isVisibleUsing instanceof \Closure) {
            return call_user_func($this->isVisibleUsing);
        }

        return true;
    }

    public function toArray(): array
    {
        return [
            'key' => $this->getKey(),
            'label' => $this->getLabel(),
            'icon' => $this->getIcon(),
            'url' => $this->getUrl(),
            'columns' => array_map(fn (MegaMenuColumn $column): array => $column->toArray(), $this->getColumns()),
        ];
    }
}
