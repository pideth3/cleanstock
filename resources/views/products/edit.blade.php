@extends('layouts.app')
@section('title','Edit product') @section('page-title','Products')
@section('content')
<div class="page-heading"><div><div class="eyebrow">INVENTORY CATALOG</div><h1>Edit product</h1><p>Update product details. Use Stock Movements to change quantity.</p></div><a href="{{ route('products.index') }}" class="btn btn-light">Back to products</a></div>
<form method="POST" action="{{ route('products.update',$product) }}" class="panel-card form-panel">@csrf @method('PUT') @include('products._form')<div class="form-actions"><a href="{{ route('products.index') }}" class="btn btn-light">Cancel</a><button class="btn btn-primary">Update product</button></div></form>
@endsection
