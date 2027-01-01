@extends('layouts.app') @section('title','Record stock') @section('page-title','Stock movements')
@section('content')
<div class="page-heading"><div><div class="eyebrow">INVENTORY CONTROL</div><h1>Record stock movement</h1><p>Choose a movement type and enter the quantity.</p></div><a href="{{ route('stock.index') }}" class="btn btn-light">Back to movements</a></div>
<form method="POST" action="{{ route('stock.store') }}" class="panel-card form-panel">@csrf
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Product *</label><select class="form-select" name="product_id" required><option value="">Choose product</option>@foreach($products as $p)<option value="{{ $p->id }}" @selected(old('product_id')==$p->id)>{{ $p->name }} ({{ $p->sku }}) — Available: {{ $p->quantity }} {{ $p->unit }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Movement type *</label><select class="form-select" name="type" id="movementType" required><option value="in" @selected(old('type')==='in')>Stock In — receive goods</option><option value="out" @selected(old('type')==='out')>Stock Out — issue goods</option><option value="adjustment" @selected(old('type')==='adjustment')>Adjustment — set physical count</option></select></div>
<div class="col-md-6"><label class="form-label">Quantity *</label><input class="form-control" type="number" min="1" name="quantity" value="{{ old('quantity',1) }}" required><small class="text-muted" id="quantityHelp">For adjustment, enter the new actual stock count.</small></div>
<div class="col-md-6"><label class="form-label">Movement date *</label><input class="form-control" type="date" name="movement_date" value="{{ old('movement_date',date('Y-m-d')) }}" required></div>
<div class="col-md-6"><label class="form-label">Supplier (for stock in)</label><select class="form-select" name="supplier_id"><option value="">No supplier selected</option>@foreach($suppliers as $s)<option value="{{ $s->id }}" @selected(old('supplier_id')==$s->id)>{{ $s->name }}</option>@endforeach</select></div>
<div class="col-md-6"><label class="form-label">Unit cost ($)</label><input class="form-control" type="number" step=".01" min="0" name="unit_cost" value="{{ old('unit_cost') }}"></div>
<div class="col-12"><label class="form-label">Reference / invoice number</label><input class="form-control" name="reference" value="{{ old('reference') }}" placeholder="e.g. PO-2026-001"></div>
<div class="col-12"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="3">{{ old('notes') }}</textarea></div>
</div>
<div class="alert alert-info mt-4 mb-0"><i class="bi bi-info-circle me-1"></i> Stock In increases quantity. Stock Out decreases quantity. Adjustment replaces the current quantity with the physical count entered.</div>
<div class="form-actions"><a href="{{ route('stock.index') }}" class="btn btn-light">Cancel</a><button class="btn btn-primary">Save movement</button></div></form>
@endsection
