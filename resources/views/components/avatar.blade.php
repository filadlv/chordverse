@props(['user', 'size' => 36])

@if($user && $user->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="Avatar {{ $user->name }}"
         class="avatar" width="{{ $size }}" height="{{ $size }}"
         style="width:{{ $size }}px;height:{{ $size }}px">
@else
    <span class="avatar avatar-initials" aria-hidden="true"
          style="width:{{ $size }}px;height:{{ $size }}px;font-size:{{ (int) round($size * 0.42) }}px">{{ $user ? mb_strtoupper(mb_substr($user->name, 0, 1)) : '?' }}</span>
@endif
