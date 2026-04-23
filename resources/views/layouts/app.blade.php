    <x-layouts.app.sidebar :title="$title ?? null">
      <flux:main>
        <!DOCTYPE html>
        <html>

        <head>
          @vite(['resources/css/app.css', 'resources/js/app.js'])
          @livewireStyles
        </head>

        <body>

          {{ $slot }}

          @livewireScripts

        </body>

        </html>
      </flux:main>
    </x-layouts.app.sidebar>