<!DOCTYPE html>
<html lang="en">

<head>
    <title>Bootstrap Example</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body>


    <div class="col-9">
        <div class="row">
            <div class="card">
                <div class="card-header">
                    Crud
                </div>
                <div class="card-body">
                    <form action="{{ route('product.update', $product->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <label for="" class="form-label">Product Name:</label>
                        <input type="text" name="name" value="{{ $product->name }}" class="form-control">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    <br>


                        <label for="" class="form-label">Product Price</label>
                        <input type="text" value="{{ $product->price }}" name="price" class="form-control">
                        @error('price')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        <br>

                        <button class="btn btn-primary">Save</button>
                    </form>
                </div>
            </div>


        </div>
    </div>




</body>

</html>
