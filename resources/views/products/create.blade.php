@extends('layouts.app')
@section('title','Add product') @section('page-title','Products')
@section('content')
<div class="page-heading"><div><div class="eyebrow">INVENTORY CATALOG</div><h1>Add product</h1><p>Create a new item in your warehouse catalog.</p></div><a href="{{ route('products.index') }}" class="btn btn-light">Back to products</a></div>
<form method="POST" action="{{ route('products.store') }}" class="panel-card form-panel">@csrf @include('products._form')<div class="form-actions"><a href="{{ route('products.index') }}" class="btn btn-light">Cancel</a><button class="btn btn-primary">Save product</button></div></form>
@endsection
