@extends('layouts.admin')

@section('title', 'Edit Product')
@section('header', 'Edit Product')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit Product: {{ $product->nom_produit }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="nom_produit" class="form-control @error('nom_produit') is-invalid @enderror" 
                           value="{{ old('nom_produit', $product->nom_produit) }}" required>
                    @error('nom_produit')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category *</label>
                    <select name="categorie_id" class="form-control @error('categorie_id') is-invalid @enderror" required>
                        <option value="">Select Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ old('categorie_id', $product->categorie_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('categorie_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Price (DA) *</label>
                    <input type="number" step="0.01" name="prix" class="form-control @error('prix') is-invalid @enderror" 
                           value="{{ old('prix', $product->prix) }}" required>
                    @error('prix')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stock Quantity *</label>
                    <input type="number" name="nb_rest" class="form-control @error('nb_rest') is-invalid @enderror" 
                           value="{{ old('nb_rest', $product->nb_rest) }}" required>
                    @error('nb_rest')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">Description *</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                              rows="5" required>{{ old('description', $product->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">Current Images</label>
                    <div class="row">
                        @foreach($product->images as $image)
                            <div class="col-md-3 mb-2" id="image-{{ $image->id }}">
                                <div class="card">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" 
                                         class="card-img-top" alt="Product Image"
                                         style="height: 150px; object-fit: cover;">
                                    <div class="card-body text-center">
                                        <button type="button" class="btn btn-danger btn-sm delete-image" 
                                                data-image-id="{{ $image->id }}" data-product-id="{{ $product->id }}">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="col-12 mb-3">
                    <label class="form-label">Add New Images</label>
                    <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                    <small class="text-muted">You can select multiple images (JPEG, PNG, JPG, GIF). Max 2MB each.</small>
                </div>
            </div>
            
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Product
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Preview uploaded images -->
<div class="card mt-4" id="imagePreviewCard" style="display: none;">
    <div class="card-header">
        <h5 class="mb-0">New Images Preview</h5>
    </div>
    <div class="card-body">
        <div class="row" id="imagePreview"></div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Preview images before upload
    $('input[name="images[]"]').on('change', function() {
        const previewContainer = $('#imagePreview');
        previewContainer.empty();
        
        const files = this.files;
        
        if (files.length > 0) {
            $('#imagePreviewCard').show();
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewContainer.append(`
                        <div class="col-md-3 mb-2">
                            <div class="card">
                                <img src="${e.target.result}" class="card-img-top" style="height: 150px; object-fit: cover;">
                                <div class="card-body text-center">
                                    <small class="text-muted">${file.name}</small>
                                </div>
                            </div>
                        </div>
                    `);
                }
                
                reader.readAsDataURL(file);
            }
        } else {
            $('#imagePreviewCard').hide();
        }
    });
    
    // Delete image via AJAX
    $('.delete-image').on('click', function() {
        const imageId = $(this).data('image-id');
        const productId = $(this).data('product-id');
        const button = $(this);
        
        if (confirm('Are you sure you want to delete this image?')) {
            $.ajax({
                url: `/admin/products/${productId}/images/${imageId}`,
                type: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        $(`#image-${imageId}`).fadeOut(300, function() {
                            $(this).remove();
                        });
                        toastr.success('Image deleted successfully');
                    } else {
                        toastr.error('Failed to delete image');
                    }
                },
                error: function() {
                    toastr.error('Error deleting image');
                }
            });
        }
    });
</script>
@endpush