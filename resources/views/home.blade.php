<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</head>

<body>
    {{-- <p>Hi would you like some, {{$food}}</p> --}}

    {{-- loop for laravel --}}

    {{-- @foreach ($students as $item)
        <li>Welcome, {{ $item }}</li>
    @endforeach --}}

    {{-- form --}}
    <div class="col-6 mx-auto border p-3 mt-5 rounded-5">
        <form action="/register" method="POST">
            @csrf
            @if (isset($status))
                <span class="text-center text-{{$status ? 'success' : 'danger'}}">{{$message}}</span>
                {{-- <span class="text-center text-success">{{$message}}</span>
            @else
                <span class="text-center text-danger">{{$message}}</span> --}}
            @endif
            <h4 class="text-center">Register Here!</h4>
            <div class="form-group mb-2">
                <label for="fullname">Fullname</label>
                <input type="text" class="form-control" name="fullname">
            </div>
            @if ($errors->has('fullname'))
                <small class="text-danger">{{$errors->first('fullname')}}</small>
            @endif
            <div class="form-group mb-2">
                <label for="email">Email</label>
                <input type="email" class="form-control" name="email">
            </div>
            @if($errors->has('email'))
                <small class="text-danger">{{$errors->first('email')}}</small>
            @endif
            <div class="form-group mb-2">
                <label for="passord">Password</label>
                <input type="password" class="form-control" name="password">
            </div>
            @if($errors->has('password'))
                <small class="text-danger">{{$errors->first('password')}}</small>
            @endif
            <div class="form-group mt-3">
                <button class="btn btn-success w-100" type="submit">
                    Submit
                </button>
            </div>
        </form>
    </div>

</body>

</html>
