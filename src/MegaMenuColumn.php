<?php

declare(strict_types=1);

namespace Skylence\FilamentMegaMenu;

class MegaMenuColumn
{
    /** @var array<MegaMenuLink> */
    protected array $links = [];

    protected ?\Closure $isVisibleUsing = null;

    public static function make(string $title): static
    {
        return new static($title);
    }

    public function __construct(protected string $title) {}

    /**
     * @param  array<MegaMenuLink>  $links
     */
    public function links(array $links): static
    {
        $this->links = $links;

        return $this;
    }

    public function visible(\Closure $callback): static
    {
        $this->isVisibleUsing = $callback;

        return $this;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    /**
     * @return array<MegaMenuLink>
     */
    public function getLinks(): array
    {
        return array_filter($this->links, fn (MegaMenuLink $link): bool => $link->isVisible());
    }

    public function isVisible(): bool
    {
        if ($this->isVisibleUsing instanceof \Closure) {
            return call_user_func($this->isVisibleUsing);
        }

        return count($this->getLinks()) > 0;
    }

    public function toArray(): array
    {
        return [
            'title' => $this->getTitle(),
            'links' => array_map(fn (MegaMenuLink $link): array => $link->toArray(), $this->getLinks()),
        ];
    }
}
