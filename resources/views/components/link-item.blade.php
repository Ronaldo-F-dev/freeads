@props([
    "active" => false
])
<li>
    <a {{ $attributes }} style="{{ $active === true ? 'font-weight:bold;color:white;' : '' }}">
        {{$slot}}
    </a>
</li>
