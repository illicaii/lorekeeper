<div class="col-md-3 col-6 text-center align-self-center inventory-item">
    @if ($item->has_image)
        <a class="badge" style="border-radius:.5em;" href="{{ $item->url }}">
            <img class="my-1 modal-image" style="max-height:150px; border-radius:.5em;" src="{{ $item->imageUrl }}" alt="{{ $item->name }}" data-id="{{ $item->id }}" width="150px" />
        </a>
    @endif
    <p>
        @if (!$item->is_released)
            <i class="fas fa-eye-slash mr-1"></i>
        @endif
        {!! $item->displayName !!}
    </p>
    <div class="category-id d-none">
        {{ isset($item->item_category_id) ? $item->item_category_id : 'none' }}
    </div>
</div>
