@extends('admin.layout')

@section('content')
    <h1>Add Product</h1>
    <div class="admin-form">
        <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
            @csrf
            <label>Name:</label>
            <input type="text" name="name" value="{{ old('name') }}">

            <label>Description:</label>
            <textarea name="description">{{ old('description') }}</textarea>

            <label>Price:</label>
            <input type="text" name="price" value="{{ old('price') }}">

            <label>Rating (1-5):</label>
            <input type="number" name="rating" min="1" max="5" value="{{ old('rating') }}">

            <label>Colors:</label>
            <div class="checkbox-group">
                <input type="checkbox" name="colors[]" value="Noir"> <span>Noir</span>
                <input type="checkbox" name="colors[]" value="Blanc"> <span>Blanc</span>
                <input type="checkbox" name="colors[]" value="Rouge"> <span>Rouge</span>
                <input type="checkbox" name="colors[]" value="Bleu"> <span>Bleu</span>
                <input type="checkbox" name="colors[]" value="Vert"> <span>Vert</span>
                <input type="checkbox" name="colors[]" value="Jaune"> <span>Jaune</span>
                <input type="checkbox" name="colors[]" value="Gris"> <span>Gris</span>
                <input type="checkbox" name="colors[]" value="Marron"> <span>Marron</span>
                <input type="checkbox" name="colors[]" value="Rose"> <span>Rose</span>
                <input type="checkbox" name="colors[]" value="Beige"> <span>Beige</span>
            </div>

            <label>Sizes & Stock:</label>
            <div class="sizes-group">
                @foreach(['XS','S','M','L','XL','XXL'] as $size)
                    <div class="size-item">
                        <input type="checkbox" name="sizes[]" value="{{ $size }}">
                        <span>{{ $size }}</span>
                        <input type="checkbox" name="out_of_stock[]" value="{{ $size }}">
                        <span class="out-of-stock-label">Out of stock</span>
                    </div>
                @endforeach
            </div>

            <label>Image principale:</label>
            <input type="file" name="image">

            <label>Images slider:</label>
            <input type="file" name="images[]" multiple>

            <br>
            <button type="submit" class="btn-gold" style="margin-top: 20px;">Add Product</button>
        </form>
        <a href="/admin/products" class="btn-edit" style="margin-top: 10px; display:inline-block;">Cancel</a>
    </div>

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li style="color:red;">{{ $error }}</li>
            @endforeach
        </ul>
    @endif
@endsection