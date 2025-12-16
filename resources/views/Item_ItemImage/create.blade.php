<div>
    <form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">
        @csrf

        <input type="file" name="images[]" multiple accept="image/*">

        <button type="submit">Save</button>
    </form>

</div>