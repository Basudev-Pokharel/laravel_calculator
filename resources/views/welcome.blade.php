<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Laravel | Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

</head>

<body>
    <h1 class="text-success text-center w-100 bg-dark p-2 text-white">Laravel Simple Calculator</h1>
    <div class="container m-auto border border-4 border-amber-300">
        <form action="{{ route('calculate') }}
        " class='m-2' method="POST">
            @csrf
            <div class="input-group mb-3">
                <span class="input-group-text">Enter Your First Number</span>
                <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)" name='num1'
                    value='{{ old('num1') }}'>
                <span class="input-group-text">.00</span>
            </div>
            @error('num1')
                <div class="alert alert-danger" role="alert">
                    {{ $message }}
                </div>
            @enderror
            <div class="input-group mb-3">
                <span class="input-group-text">Enter Your Second Number</span>
                <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)" name='num2'
                    value='{{ old('num2') }}'>
                <span class="input-group-text">.00</span>
            </div>
            @error('num2')
                <div class="alert alert-danger" role="alert">
                    {{ $message }}
                </div>
            @enderror
            <div class='d-flex gap-2 '>
                <select name="op" id="" class="form-select w-auto" aria-label="Default select example">
                    <option selected value='plus'>+</option>
                    <option value="minus">-</option>
                    <option value="into">*</option>
                    <option value="divide">/</option>
                </select>
                <button type="submit" class='btn btn-primary btn-sm'>Calculate</button>
            </div>
            @if (session('result'))
                <h2 class='text-success my-2'>The result is {{ session('result') }}</h2>
            @endif
        </form>
    </div>
    <footer class='p-2 bg-dark '>
        <div class="row px-3">
            <h2 class="text-white col">Connect with me on Socials</h2>
            <div class='col d-flex justify-content-end align-items-center gap-3'>
                <a href="https://www.linkedin.com/in/basudev-pokharel/" class='fs-3'>LinkedIn</a>
                <a href="https://github.com/Basudev-Pokharel" class='fs-3'>Github</a>
            </div>
        </div>
    </footer>
</body>

</html>
