@extends('nav')
    @section('content')
<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>الشركات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            direction: rtl;
            background-color: #f8f9fa;
            padding: 30px;
        }
        .company-card {
            margin-bottom: 30px;
        }
        .company-card img {
            height: 150px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<div class="container">
    <h2 class="mb-4 text-center">الشركات</h2>
    <div class="row">
        @foreach($companies as $company)
            <div class="col-md-3 company-card">
                <div class="card h-100 shadow">
                    <img src="{{ asset('storage/' . $company->image) }}" class="card-img-top" alt="صورة الشركة">
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $company->name }}</h5>
                        <a href="{{ route('company.show', $company->id) }}" class="btn btn-primary mt-2">عرض المنتجات</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>
@endsection
