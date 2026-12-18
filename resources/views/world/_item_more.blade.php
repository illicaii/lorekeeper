@foreach ($items as $item)
    @include('world._item_entry_small', ['item' => $item])
@endforeach

@if (count($items) != 0)
    <script>
        $(document).ready(function() {
            $('.modal-image').on('click', function(e) {
                e.preventDefault();
                loadModal("{{ url('world/item-index') }}/" + $(this).data('id'), 'Item Detail');
            });
        })
    </script>
@endif
