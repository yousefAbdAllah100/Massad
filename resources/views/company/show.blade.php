@extends('nav')
@section('content')
    <a type="submit" href="{{route('product.create',[$company->id])}}"> create product</a>
<h2>{{ $company->name }}</h2>
<img src="{{ asset('storage/' . $company->profile_image) }}" width="150" alt="شعار الشركة">

<h3>المنتجات:</h3>
<ul>
    @foreach($company->products as $product)
        <li>{{ $product->name }} - {{ $product->price }} جنيه</li>
    @endforeach
</ul>

@endsection
