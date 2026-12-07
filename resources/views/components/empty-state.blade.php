@props(['message', 'tone' => 'light'])

<div class="col-12">
    <div class="alert alert-{{ $tone }} border mb-0">{{ $message }}</div>
</div>
