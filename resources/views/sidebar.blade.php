<div
    x-data="{
        activeMenu: null,
        activeSection: @js($activeSection),
        isOpen: false,
        openMenu(key) {
            if (this.activeMenu === key && this.isOpen) {
                this.closeMenu();
            } else {
                this.activeMenu = key;
                this.isOpen = true;
            }
        },
        closeMenu() {
            this.isOpen = false;
            this.activeMenu = null;
        },
        handleOutsideClick(event) {
            if (!this.$refs.sidebar.contains(event.target) && !this.$refs.panel.contains(event.target)) {
                this.closeMenu();
            }
        },
        isActive(key) {
            return this.activeMenu === key || (!this.isOpen && this.activeSection === key);
        }
    }"
    class="mega-menu-sidebar-wrapper"
    @keydown.escape.window="closeMenu()"
>
    {{-- Icon Sidebar --}}
    <aside x-ref="sidebar" class="fixed left-0 top-0 z-50 flex h-screen w-16 flex-col border-r border-gray-200 glass dark:border-white/5">
        {{-- Logo --}}
        <div class="flex h-16 items-center justify-center border-b border-gray-200 dark:border-white/10">
            <a href="{{ $logoUrl }}" class="text-primary-500">
                @if($logoIcon)
                    <x-dynamic-component :component="$logoIcon" class="h-8 w-8" />
                @endif
            </a>
        </div>

        {{-- Menu Icons --}}
        <nav class="flex flex-1 flex-col overflow-y-auto">
            @foreach($menuItems as $item)
                @if(empty($item['columns']))
                    {{-- Direct link (no submenu) --}}
                    <a
                        href="{{ $item['url'] ?? '#' }}"
                        wire:navigate
                        class="group relative flex flex-col items-center py-3 text-gray-600 transition-colors hover:bg-gray-200 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white"
                        :class="{ 'fi-sidebar-item-active bg-primary-50 dark:bg-primary-400/10 text-primary-600 dark:text-primary-400': isActive('{{ $item['key'] }}') }"
                    >
                        <x-dynamic-component :component="$item['icon']" class="h-5 w-5" />
                        <span class="mt-1 text-[10px] font-medium">{{ $item['label'] }}</span>
                    </a>
                @else
                    {{-- Menu with submenu panel --}}
                    <button
                        type="button"
                        @click="openMenu('{{ $item['key'] }}')"
                        class="group relative flex w-full flex-col items-center py-3 text-gray-600 transition-colors hover:bg-gray-200 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white"
                        :class="{ 'fi-sidebar-item-active bg-primary-50 dark:bg-primary-400/10 text-primary-600 dark:text-primary-400': isActive('{{ $item['key'] }}') }"
                    >
                        <x-dynamic-component :component="$item['icon']" class="h-5 w-5" />
                        <span class="mt-1 text-[10px] font-medium">{{ $item['label'] }}</span>
                    </button>
                @endif
            @endforeach
        </nav>
    </aside>

    {{-- Mega Menu Panel --}}
    <div
        x-ref="panel"
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-x-4"
        x-transition:enter-end="opacity-100 translate-x-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-x-0"
        x-transition:leave-end="opacity-0 -translate-x-4"
        class="fixed left-16 top-0 z-40 h-screen overflow-y-auto border-r border-gray-200 glass rounded-br-[5rem] dark:border-white/5"
        style="width: {{ $panelWidth }}px; max-width: calc(100vw - 4rem);"
        x-cloak
    >
        @foreach($menuItems as $item)
            @if(!empty($item['columns']))
                <div
                    x-show="activeMenu === '{{ $item['key'] }}'"
                    x-transition:enter="transition ease-out duration-150 delay-100"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="h-full"
                >
                    {{-- Panel Header --}}
                    <div class="flex items-center justify-between border-b border-gray-200 px-6 py-3.5 dark:border-white/10">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $item['label'] }}</h2>
                        <button
                            @click="closeMenu()"
                            type="button"
                            class="rounded-lg p-2 text-gray-500 transition-colors hover:bg-gray-200 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white"
                        >
                            <x-heroicon-o-x-mark class="h-5 w-5" />
                        </button>
                    </div>

                    {{-- Panel Content - Multi-column Grid --}}
                    <div class="grid grid-cols-2 gap-6 p-6 md:grid-cols-3 lg:grid-cols-4">
                        @foreach($item['columns'] as $column)
                            <div class="space-y-3">
                                <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                    {{ $column['title'] }}
                                </h3>
                                <ul class="space-y-1">
                                    @foreach($column['links'] as $link)
                                        <li>
                                            @if($link['isDisabled'] ?? false)
                                                <span
                                                    class="flex cursor-not-allowed items-center gap-2 rounded px-2 py-1.5 text-sm text-gray-400 dark:text-gray-600"
                                                >
                                                    @if(!empty($link['icon']))
                                                        <x-dynamic-component :component="$link['icon']" class="h-4 w-4 opacity-50" />
                                                    @endif
                                                    <span>{{ $link['label'] }}</span>
                                                    @if(!empty($link['badge']))
                                                        <span class="ml-auto inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-600">
                                                            {{ $link['badge'] }}
                                                        </span>
                                                    @endif
                                                </span>
                                            @else
                                                <a
                                                    href="{{ $link['url'] }}"
                                                    wire:navigate
                                                    @click="closeMenu()"
                                                    class="flex items-center gap-2 rounded px-2 py-1.5 text-sm text-gray-700 transition-colors hover:bg-gray-200 hover:text-gray-900 dark:text-gray-300 dark:hover:bg-gray-700 dark:hover:text-white {{ $link['isActive'] ?? false ? 'bg-primary-50 text-primary-700 dark:bg-primary-900/50 dark:text-primary-400' : '' }}"
                                                >
                                                    @if(!empty($link['icon']))
                                                        <x-dynamic-component :component="$link['icon']" class="h-4 w-4" />
                                                    @endif
                                                    <span>{{ $link['label'] }}</span>
                                                    @if(!empty($link['badge']))
                                                        <span class="ml-auto inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium {{ $link['badgeColor'] ?? 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }}">
                                                            {{ $link['badge'] }}
                                                        </span>
                                                    @endif
                                                </a>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    {{-- Overlay --}}
    <div
        x-show="isOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 z-30 bg-black/50"
        @click="handleOutsideClick($event)"
        x-cloak
    ></div>
</div>
