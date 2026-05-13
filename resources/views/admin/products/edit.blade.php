@extends('admin.layout')

@section('content')
    <h1>Edit Product</h1>
    <div class="admin-form">
        <form method="POST" action="{{ route('products.update', $product->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <label>Name:</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}">

            <label>Description:</label>
            <textarea name="description">{{ old('description', $product->description) }}</textarea>

            <label>Price:</label>
            <input type="text" name="price" value="{{ old('price', $product->price) }}">

            <label>Rating (1-5):</label>
            <input type="number" name="rating" min="1" max="5" value="{{ old('rating', $product->rating) }}">

            <label>Colors:</label>
            @php $savedColors = $product->colors ? explode(',', $product->colors) : []; @endphp
            <div class="checkbox-group">
                <input type="checkbox" name="colors[]" value="Noir" {{ in_array('Noir', $savedColors) ? 'checked' : '' }}> <span>Noir</span>
                <input type="checkbox" name="colors[]" value="Blanc" {{ in_array('Blanc', $savedColors) ? 'checked' : '' }}> <span>Blanc</span>
                <input type="checkbox" name="colors[]" value="Rouge" {{ in_array('Rouge', $savedColors) ? 'checked' : '' }}> <span>Rouge</span>
                <input type="checkbox" name="colors[]" value="Bleu" {{ in_array('Bleu', $savedColors) ? 'checked' : '' }}> <span>Bleu</span>
                <input type="checkbox" name="colors[]" value="Vert" {{ in_array('Vert', $savedColors) ? 'checked' : '' }}> <span>Vert</span>
                <input type="checkbox" name="colors[]" value="Jaune" {{ in_array('Jaune', $savedColors) ? 'checked' : '' }}> <span>Jaune</span>
                <input type="checkbox" name="colors[]" value="Gris" {{ in_array('Gris', $savedColors) ? 'checked' : '' }}> <span>Gris</span>
                <input type="checkbox" name="colors[]" value="Marron" {{ in_array('Marron', $savedColors) ? 'checked' : '' }}> <span>Marron</span>
                <input type="checkbox" name="colors[]" value="Rose" {{ in_array('Rose', $savedColors) ? 'checked' : '' }}> <span>Rose</span>
                <input type="checkbox" name="colors[]" value="Beige" {{ in_array('Beige', $savedColors) ? 'checked' : '' }}> <span>Beige</span>
            </div>

            <label>Sizes & Stock:</label>
            @php
                $savedSizes = $product->sizes ? explode(',', $product->sizes) : [];
                $savedStock = $product->stock ? json_decode($product->stock, true) : [];
            @endphp
            <div class="sizes-group">
                @foreach(['XS','S','M','L','XL','XXL'] as $size)
                    <div class="size-item">
                        <input type="checkbox" name="sizes[]" value="{{ $size }}"
                            {{ in_array($size, $savedSizes) ? 'checked' : '' }}>
                        <span>{{ $size }}</span>
                        <input type="checkbox" name="out_of_stock[]" value="{{ $size }}"
                            {{ isset($savedStock[$size]) && $savedStock[$size] === false ? 'checked' : '' }}>
                        <span class="out-of-stock-label">Out of stock</span>
                    </div>
                @endforeach
            </div>

            <label>Image principale:</label>
            <input type="file" name="image">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" width="100" class="preview-image">
            @endif

            <label>Images slider:</label>
            <input type="file" name="images[]" multiple>
            @if($product->images->count() > 0)
                <div class="slider-previews">
                    @foreach($product->images as $img)
                        <img src="{{ asset('storage/' . $img->image) }}" width="80" class="preview-image">
                    @endforeach
                </div>
            @endif

            <br>
            <button type="submit" class="btn-gold" style="margin-top: 20px;">Update Product</button>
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