<div class="col-md-3 col-6 text-center align-self-center inventory-item">
    @if ($item->first()->has_image)
        <a class="badge" style="border-radius:.5em;" href="{{ $item->first()->url }}">
            <img class="my-1 modal-image" style="max-height:150px; border-radius:.5em;" src="{{ $item->first()->imageUrl }}" alt="{{ $item->first()->name }}" data-id="{{ $item->first()->id }}" width="150px" />
        </a>
    @endif
    <p>
        @if (!$item->first()->is_released)
            <i class="fas fa-eye-slash mr-1"></i>
        @endif
        {!! $item->first()->displayName !!}
    </p>
</div>
