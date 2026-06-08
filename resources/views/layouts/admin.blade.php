{{--
This is the admin layout for the dashboard. It includes a sidebar and a main content area.
resources/views/layouts/admin.blade.php
--}}
<x-layouts::admin.sidebar :title="$title ?? null">
    <flux:main>
        {{ $slot }}
    </flux:main>
</x-layouts::admin.sidebar>