<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Edit Product</h1> 
    <div>
        @if ($errors->any())
    
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            @endif
        
     
     </div>


        <form  method="post"action="{{ route('products.update', ['product' => $product]) }}">
          @csrf
          @method('PUT')
            <div>
                <label>Name:</label>
                <input type="text"  name="name" placeholder=" name" value="{{ $product->name }}" required>
            </div>
            <div>
                <label >Qty:</label>
                <input type="text" name="qty" placeholder="quantity" value="{{ $product->qty }}" required>
            </div>
            <div>
                <label>Price:</label>
                <input type="text"  name="price" placeholder="price" value="{{ $product->price }}" required>
            </div>
            <div>
                <label>Description:</label>
                <input type="text" name="description" placeholder="description" value="{{ $product->description }}" required>
            </div>
            <div>
                <input type="submit" value="update"> 
            </div>
    
</body>
</html>