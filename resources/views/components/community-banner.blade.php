@php
$current = 'novapackages';

$tools = [
    'laravelversions' => ['name' => 'Laravel Versions', 'url' => 'https://laravelversions.com', 'color' => '#3b82f6'],
    'phpreleases' => ['name' => 'PHP Releases', 'url' => 'https://phpreleases.com', 'color' => '#14b8a6'],
    'novapackages' => ['name' => 'Nova Packages', 'url' => 'https://novapackages.com', 'color' => '#6366f1'],
    'laraveltricks' => ['name' => 'Laravel Tricks', 'url' => 'https://laravel-tricks.com', 'color' => '#f59e0b'],
    'forgerecipes' => ['name' => 'Forge Recipes', 'url' => 'https://forgerecipes.com', 'color' => '#df6d20'],
    'packageport' => ['name' => 'Package Ports', 'url' => 'https://package-port.laravel.cloud', 'color' => '#ef4444'],
];

$gradient = 'linear-gradient(90deg, '.implode(', ', array_column($tools, 'color')).')';
@endphp
<div class="relative z-50 w-full bg-[#09090b] font-sans text-[13px] leading-none text-[#d4d4d8] antialiased" id="community-banner">
    <div class="mx-auto flex h-11 max-w-[1440px] items-center justify-between gap-4 px-4">
        <a href="https://tighten.com" class="group flex items-center gap-2.5 whitespace-nowrap">
            <span class="grid shrink-0 grid-cols-3 gap-0.5" aria-hidden="true">
                @foreach ($tools as $tool)
                    <span class="size-1 rounded-full bg-[var(--tool)] opacity-80 transition-opacity group-hover:opacity-100" style="--tool: {{ $tool['color'] }}"></span>
                @endforeach
            </span>
            <span><span class="font-semibold text-white">Laravel Community Tools</span> <span class="text-[#71717a] transition-colors max-[359px]:hidden group-hover:text-[#d4d4d8]">by Tighten</span></span>
        </a>

        <button type="button" class="flex cursor-pointer items-center gap-1.5 rounded-full px-3 py-1.5 font-medium text-white ring-1 ring-white/15 ring-inset hover:bg-white/10 lg:hidden" aria-expanded="false" aria-controls="community-banner-tools">
            Tools
            <svg class="size-3 transition-transform" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 4.5 3 3 3-3"/></svg>
        </button>

        <nav id="community-banner-tools" class="absolute inset-x-0 top-full hidden grid-cols-2 gap-1 bg-[#09090b] px-4 pt-1 pb-4 shadow-2xl sm:grid-cols-3 lg:static lg:flex lg:items-center lg:gap-1 lg:bg-transparent lg:p-0 lg:shadow-none" aria-label="Laravel community tools">
            @foreach ($tools as $key => $tool)
                <a
                    href="{{ $tool['url'] }}"
                    style="--tool: {{ $tool['color'] }}"
                    @if ($key === $current) aria-current="page" @endif
                    @class([
                        'group flex items-center gap-2 whitespace-nowrap rounded-full px-3 py-2.5 transition-colors lg:py-1.5',
                        'bg-white/10 font-medium text-white' => $key === $current,
                        'hover:bg-white/5 hover:text-white' => $key !== $current,
                    ])
                >
                    <span @class([
                        'size-1.5 shrink-0 rounded-full bg-[var(--tool)] transition-shadow',
                        'shadow-[0_0_8px_1px_var(--tool)]' => $key === $current,
                        'opacity-70 group-hover:opacity-100 group-hover:shadow-[0_0_8px_1px_var(--tool)]' => $key !== $current,
                    ])></span>
                    {{ $tool['name'] }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="h-px" style="background-image: {{ $gradient }}" aria-hidden="true"></div>

    <script>
        (function () {
            var banner = document.getElementById('community-banner');
            var toggle = banner.querySelector('button');
            var nav = banner.querySelector('nav');

            function setOpen(open) {
                nav.classList.toggle('hidden', !open);
                nav.classList.toggle('grid', open);
                toggle.setAttribute('aria-expanded', open);
                toggle.querySelector('svg').classList.toggle('rotate-180', open);
            }

            toggle.addEventListener('click', function () {
                setOpen(nav.classList.contains('hidden'));
            });

            document.addEventListener('click', function (e) {
                if (!banner.contains(e.target)) {
                    setOpen(false);
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    setOpen(false);
                }
            });
        })();
    </script>
</div>
