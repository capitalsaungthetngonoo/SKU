<div class="row">
    <div class="col-md-6">
        <label>List Price</label>
        <input name="ListPrice"
            value="{{ old('ListPrice', $item->ListPrice ?? '') }}"
            class="form-control">
    </div>

    <div class="col-md-6">
        <label>Sale Price</label>
        <input name="SalePrice"
            value="{{ old('SalePrice', $item->SalePrice ?? '') }}"
            class="form-control">
    </div>
</div>