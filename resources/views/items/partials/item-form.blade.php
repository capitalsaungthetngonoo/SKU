<div class="row">

    <div class="col-md-4">
        <label>Item Code</label>
        <input name="Item_Code"
            value="{{ old('Item_Code', $item->Item_Code ?? '') }}"
            class="form-control">
    </div>

    <div class="col-md-4">
        <label>Item Name</label>
        <input name="Item_Name"
            value="{{ old('Item_Name', $item->Item_Name ?? '') }}"
            class="form-control">
    </div>

    <div class="col-md-4">
        <label>JAN Code</label>
        <input name="JanCD"
            value="{{ old('JanCD', $item->JanCD ?? '') }}"
            class="form-control">
    </div>

    <div class="col-md-6 mt-2">
        <label>Maker Name</label>
        <input name="MakerName"
            value="{{ old('MakerName', $item->MakerName ?? '') }}"
            class="form-control">
    </div>

    <div class="col-md-6 mt-2">
        <label>Memo</label>
        <textarea name="Memo"
            class="form-control">{{ old('Memo', $item->Memo ?? '') }}</textarea>
    </div>

</div>