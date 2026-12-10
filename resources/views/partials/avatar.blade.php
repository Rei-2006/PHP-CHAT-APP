@php($size = $size ?? '')
@if ($u->avatarUrl())
    <img class="avatar {{ $size }}" src="{{ $u->avatarUrl() }}" alt="{{ $u->name }}">
@else
    <span class="avatar {{ $size }}">{{ $u->initial() }}</span>
@endif
