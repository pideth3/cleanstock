
<div class="mb-3"><label class="form-label">Category name *</label><input class="form-control" name="name" value="{{ old('name',$category->name) }}" required></div><div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3">{{ old('description',$category->description) }}</textarea></div>
