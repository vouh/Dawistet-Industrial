{{-- Up/down buttons that change where a record appears on the public site. Needs $route, $name, $first, $last, $class. --}}
<div class="{{ $class }} items-center gap-1">
    @foreach (['up' => ['Move up', 'M6 15l6-6 6 6', $first], 'down' => ['Move down', 'M6 9l6 6 6-6', $last]] as $direction => [$label, $path, $disabled])
        <form method="POST" action="{{ $route }}">
            @csrf @method('PATCH')
            <input type="hidden" name="direction" value="{{ $direction }}" />
            <button class="icon-btn w-11! h-11! md:w-9! md:h-9! disabled:opacity-30" @disabled($disabled) aria-label="{{ $label }}: {{ $name }}" title="{{ $label }}">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path d="{{ $path }}"/></svg>
            </button>
        </form>
    @endforeach
</div>
