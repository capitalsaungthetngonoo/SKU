@extends('layouts.app')

@section('content')

<form method="POST"
    action="{{ route('items.store') }}"
    enctype="multipart/form-data">

    @csrf

    {{-- TOP SECTION --}}
    @include('items.partials.item-form')

    <hr>

    {{-- TAB BUTTONS --}}
    <div class="mb-3">
        <button type="button" onclick="showTab('sku')">SKU Information</button>
        <button type="button" onclick="showTab('price')">Price Information</button>
        <button type="button" onclick="showTab('image')">Item Images</button>
    </div>

    {{-- BOTTOM SECTION --}}
    <div id="skuTab" class="tab">
        @include('items.partials.sku-form')
    </div>

    <div id="priceTab" class="tab" style="display:none">
        @include('items.partials.price-form')
    </div>

    <div id="imageTab" class="tab" style="display:none">
        @include('items.partials.image-form')
    </div>

    <button type="submit" class="btn btn-primary mt-3">
        Save Item
    </button>

</form>

<script>
    function showTab(tab) {
        document.querySelectorAll('.tab')
            .forEach(t => t.style.display = 'none');
        document.getElementById(tab + 'Tab').style.display = 'block';
    }
</script>

@endsection