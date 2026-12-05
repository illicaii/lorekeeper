@extends('world.layout')

@section('world-title')
    Item Index
@endsection

@section('content')
    {!! breadcrumbs(['World' => 'world', 'Items' => 'world/items', 'Visual Index' => '#']) !!}
    <h1>Item Index</h1>

    <div>
        {!! Form::open(['method' => 'GET', 'class' => '']) !!}
        <div class="form-inline justify-content-end">
            <div class="form-group ml-3 mb-3">
                {!! Form::text('name', Request::get('name'), ['class' => 'form-control', 'placeholder' => 'Name']) !!}
            </div>
            <div class="form-group ml-3 mb-3">
                {!! Form::select('item_category_id', $categoriesForSearch, Request::get('item_category_id'), ['class' => 'form-control']) !!}
            </div>
            @if (config('lorekeeper.extensions.item_entry_expansion.extra_fields'))
                <div class="form-group ml-3 mb-3">
                    {!! Form::select('artist', $artists, Request::get('artist'), ['class' => 'form-control']) !!}
                </div>
            @endif
            <div class="form-group ml-3 mb-3">
                {!! Form::submit('Search', ['class' => 'btn btn-primary']) !!}
            </div>
        </div>
        {!! Form::close() !!}
    </div>
    <div class="text-right mb-3">
        <div class="btn-group">
            <a href="#" class="btn btn-secondary active"><i class="fas fa-th"></i></a>
            <a href="/world/items" class="btn btn-secondary"><i class="fas fa-bars"></i></a>
        </div>
    </div>

    @if (!isset($items) || count($items) < 1)
        <div class="text-center">
            <i>No search results found.</i>
        </div>
    @endif

    @foreach($categories as $categoryId => $category)
        @if ($categoryId == "")
            <!-- Skips Misc. or hidden category Items  -->
            @continue;
        @endif
        <div class="item-category" style="@if(!isset($items[$categoryId])) display: none; @endif"  id="itemCategory-{{ $categoryId }}">
            <div class="card mb-3 inventory-category">
                <h5 class="card-header header-stylize inventory-header">
                    <a data-toggle="collapse" href="#itemCategory-{{ $categoryId }}-inner">
                        {!! $categories[$categoryId]->first()->name !!} <i class="fas fa-angle-down"></i>
                    </a>
                    <a href="{!! $categories[$categoryId]->first()->url !!}" class="world-entry-search text-muted">
                        <i class="fas fa-search"></i>
                    <a data-toggle="collapse" href="#itemCategory-{{ $categoryId }}">
                       {!! $category->first()->name !!} <i class="fas fa-angle-down"></i>
                    </a>
                    <a href="{!! $category->first()->url !!}" class="world-entry-search text-muted">
                       <i class="fas fa-search"></i>
                    </a>
                </h5>
                <div class="collapse show no-gutters" id="itemCategory-{{ $categoryId }}-inner">
                    <div class="card-body inventory-body">
                        <div class="row" id="itemCategory-{{ $categoryId }}-row">
                        @if (isset($items[$categoryId]))
                            @foreach ($items[$categoryId] as $item)
                                @include('world._item_entry_small', ['item' => $item->first()])
                            @endforeach
                        @endif
                        </div>
                    </div>
                <div class="collapse show no-gutters" id="itemCategory-{{ $categoryId }}">
                    <div class="card-body inventory-body">
                        @foreach ($items[$categoryId]->chunk(4) as $chunk)
                            <div class="row mb-3">
                                @foreach ($chunk as $item)
                                    @include('world._item_entry_small', ['item' => $item->first()])
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <!-- Misc. items -->
    @if (isset($items['']))
        <div class="card mb-3 inventory-category">
            <h5 class="card-header header-stylize inventory-header">
                <a data-toggle="collapse" href="#itemCategory-none">
                    Miscellaneous <i class="fas fa-angle-down"></i>
                </a>
            </h5>
            <div class="collapse show no-gutters" id="itemCategory-none">
                <div class="card-body inventory-body">
                    @foreach ($items[""]->chunk(4) as $chunk)
                        <div class="row mb-3">
                            @foreach ($chunk as $itemId => $item)
                                @include('world._item_entry_small', ['item' => $item->first()])
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
@endsection

@section('scripts')
    <script>
        $(document).ready(function() {
            $('.modal-image').on('click', function(e) {
                e.preventDefault();
                loadModal("{{ url('world/item-index') }}/" + $(this).data('id'), 'Item Detail');
            });
        })
    </script>
@endsection
