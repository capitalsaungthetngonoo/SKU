<!-- <table class="table" id="skuTable">
    <thead>
        <tr>
            <th>Size</th>
            <th>Color</th>
            <th>Size Code</th>
            <th>Color Code</th>
            <th>JAN</th>
            <th>Qty</th>
            <th></th>
        </tr>
    </thead>
    <tbody>

        @foreach(old('skus', $item->skus ?? [[]]) as $i => $sku)
        <tr>
            <td><input name="skus[{{$i}}][Size_Name]" value="{{ $sku['Size_Name'] ?? '' }}"></td>
            <td><input name="skus[{{$i}}][Color_Name]" value="{{ $sku['Color_Name'] ?? '' }}"></td>
            <td><input name="skus[{{$i}}][Size_Code]" value="{{ $sku['Size_Code'] ?? '' }}"></td>
            <td><input name="skus[{{$i}}][Color_Code]" value="{{ $sku['Color_Code'] ?? '' }}"></td>
            <td><input name="skus[{{$i}}][JanCode]" value="{{ $sku['JanCode'] ?? '' }}"></td>
            <td><input name="skus[{{$i}}][Quantity]" value="{{ $sku['Quantity'] ?? '' }}"></td>
            <td><button type="button" onclick="this.closest('tr').remove()">X</button></td>
        </tr>
        @endforeach

    </tbody>
</table>

<button type="button" onclick="addSku()">+ Add SKU</button>

<script>
    // let skuIndex = {
    //     {
    //         count(old('skus', $item - > skus ?? [1]))
    //     }
    // };
    // let skuIndex = @json(
    //     count(old('skus', isset($item) ? $item - > skus : [1]))
    // );
    let skuIndex = @json(count(old('skus', isset($item) ? $item->skus : [1])));

    function addSku() {
        document.querySelector('#skuTable tbody').insertAdjacentHTML(
            'beforeend',
            `<tr>
            <td><input name="skus[${skuIndex}][Size_Name]"></td>
            <td><input name="skus[${skuIndex}][Color_Name]"></td>
            <td><input name="skus[${skuIndex}][Size_Code]"></td>
            <td><input name="skus[${skuIndex}][Color_Code]"></td>
            <td><input name="skus[${skuIndex}][JanCode]"></td>
            <td><input name="skus[${skuIndex}][Quantity]"></td>
            <td><button type="button" onclick="this.closest('tr').remove()">X</button></td>
        </tr>`
        );
        skuIndex++;
    }
</script> -->
<table class="table" id="skuTable"
    data-sku-count="{{ count(old('skus', isset($item) ? $item->skus : [[]])) }}">
    <thead>
        <tr>
            <th>Size</th>
            <th>Color</th>
            <th>Size Code</th>
            <th>Color Code</th>
            <th>JAN</th>
            <th>Qty</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach(old('skus', $item->skus ?? [[]]) as $i => $sku)
        <tr>
            <td><input name="skus[{{ $i }}][Size_Name]" value="{{ $sku['Size_Name'] ?? $sku->Size_Name ?? '' }}"></td>
            <td><input name="skus[{{ $i }}][Color_Name]" value="{{ $sku['Color_Name'] ?? $sku->Color_Name ?? '' }}"></td>
            <td><input name="skus[{{ $i }}][Size_Code]" value="{{ $sku['Size_Code'] ?? $sku->Size_Code ?? '' }}"></td>
            <td><input name="skus[{{ $i }}][Color_Code]" value="{{ $sku['Color_Code'] ?? $sku->Color_Code ?? '' }}"></td>
            <td><input name="skus[{{ $i }}][JanCode]" value="{{ $sku['JanCode'] ?? $sku->JanCode ?? '' }}"></td>
            <td><input name="skus[{{ $i }}][Quantity]" value="{{ $sku['Quantity'] ?? $sku->Quantity ?? '' }}"></td>
            <td>
                <button type="button" onclick="this.closest('tr').remove()">X</button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<button type="button" onclick="addSku()">+ Add SKU</button>
<script>
    const table = document.getElementById('skuTable');
    let skuIndex = Number(table.dataset.skuCount);

    function addSku() {
        table.querySelector('tbody').insertAdjacentHTML(
            'beforeend',
            `
            <tr>
                <td><input name="skus[${skuIndex}][Size_Name]"></td>
                <td><input name="skus[${skuIndex}][Color_Name]"></td>
                <td><input name="skus[${skuIndex}][Size_Code]"></td>
                <td><input name="skus[${skuIndex}][Color_Code]"></td>
                <td><input name="skus[${skuIndex}][JanCode]"></td>
                <td><input name="skus[${skuIndex}][Quantity]"></td>
                <td>
                    <button type="button" onclick="this.closest('tr').remove()">X</button>
                </td>
            </tr>
            `
        );
        skuIndex++;
    }
</script>