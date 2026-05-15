@extends('layouts.admin')

@section('title', 'Edit Product')
@section('header', 'Edit Product')

@section('content')
<div class="product-form-container">
    <div class="form-card">
        <div class="form-card-header">
            <h5><i class="fas fa-edit"></i> Edit Product: {{ $product->nom_produit }}</h5>
            <p>Update the product information below</p>
        </div>
        <div class="form-card-body">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm">
                @csrf
                @method('PUT')
                
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Product Name <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-tag"></i>
                            <input type="text" name="nom_produit" class="form-control @error('nom_produit') is-invalid @enderror" 
                                   value="{{ old('nom_produit', $product->nom_produit) }}" required>
                        </div>
                        @error('nom_produit')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Category <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-folder"></i>
                            <select name="categorie_id" class="form-control @error('categorie_id') is-invalid @enderror" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                        {{ old('categorie_id', $product->categorie_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('categorie_id')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Price (DA) <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-dollar-sign"></i>
                            <input type="number" step="0.01" name="prix" class="form-control @error('prix') is-invalid @enderror" 
                                   value="{{ old('prix', $product->prix) }}" required>
                        </div>
                        @error('prix')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Stock Quantity <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-boxes"></i>
                            <input type="number" name="nb_rest" class="form-control @error('nb_rest') is-invalid @enderror" 
                                   value="{{ old('nb_rest', $product->nb_rest) }}" required>
                        </div>
                        @error('nb_rest')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="form-group full-width">
                        <label class="form-label">Description <span class="required">*</span></label>
                        <div class="input-icon">
                            <i class="fas fa-align-left"></i>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                      rows="6" required>{{ old('description', $product->description) }}</textarea>
                        </div>
                        @error('description')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Current Images Section -->
                    <div class="form-group full-width">
                        <label class="form-label">Current Images</label>
                        <div class="current-images" id="currentImages">
                            @foreach($product->images as $image)
                                <div class="image-item" id="image-{{ $image->id }}">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" alt="Product Image">
                                    <button type="button" class="remove-image-btn" data-image-id="{{ $image->id }}" data-product-id="{{ $product->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                        @if($product->images->isEmpty())
                            <p class="text-muted">No images uploaded yet.</p>
                        @endif
                    </div>
                    
                    <!-- Add New Images Section -->
                    <div class="form-group full-width">
                        <label class="form-label">Add New Images</label>
                        <div class="file-upload-area" id="fileUploadArea">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Drag & drop images here or click to browse</p>
                            <input type="file" name="images[]" id="fileInput" multiple accept="image/*" style="display: none;">
                            <button type="button" class="browse-btn" onclick="document.getElementById('fileInput').click()">
                                <i class="fas fa-folder-open"></i> Browse Files
                            </button>
                            <small class="text-muted">You can select multiple images (JPEG, PNG, JPG, GIF). Max 2MB each.</small>
                        </div>
                        <div id="imagePreview" class="image-preview"></div>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Update Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn-cancel">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    :root {
        --yellow: #FFD700;
        --orange: #FF8C00;
        --black: #0A0A0A;
        --dark-gray: #1A1A1A;
        --gray: #2A2A2A;
        --white: #FFFFFF;
        --text-gray: #B0B0B0;
        --error: #f44336;
        --success: #4CAF50;
    }
    
    .product-form-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .form-card {
        background: var(--dark-gray);
        border-radius: 20px;
        border: 1px solid rgba(255, 215, 0, 0.1);
        overflow: hidden;
    }
    
    .form-card-header {
        padding: 20px 25px;
        border-bottom: 1px solid rgba(255, 215, 0, 0.1);
        background: rgba(255, 215, 0, 0.03);
    }
    
    .form-card-header h5 {
        color: var(--yellow);
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 5px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .form-card-header p {
        color: var(--text-gray);
        font-size: 13px;
        margin: 0;
    }
    
    .form-card-body {
        padding: 25px;
    }
    
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .form-group.full-width {
        grid-column: span 2;
    }
    
    .form-label {
        color: var(--white);
        font-size: 13px;
        font-weight: 500;
    }
    
    .required {
        color: var(--error);
    }
    
    .input-icon {
        position: relative;
    }
    
    .input-icon i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-gray);
        font-size: 14px;
    }
    
    .form-control {
        width: 100%;
        padding: 10px 15px 10px 40px;
        background: var(--black);
        border: 1px solid #333;
        border-radius: 10px;
        color: var(--white);
        font-size: 14px;
        transition: all 0.2s;
    }
    
    .form-control:focus {
        outline: none;
        border-color: var(--yellow);
        box-shadow: 0 0 8px rgba(255, 215, 0, 0.2);
    }
    
    textarea.form-control {
        padding: 12px 15px 12px 40px;
        resize: vertical;
    }
    
    .error-message {
        color: var(--error);
        font-size: 12px;
        margin-top: 5px;
    }
    
    /* Current Images */
    .current-images {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
    }
    
    .image-item {
        position: relative;
        width: 120px;
        height: 120px;
        border-radius: 12px;
        overflow: hidden;
        border: 2px solid #333;
        transition: all 0.2s;
    }
    
    .image-item:hover {
        border-color: var(--yellow);
    }
    
    .image-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .remove-image-btn {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(244, 67, 54, 0.9);
        border: none;
        color: white;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s;
    }
    
    .remove-image-btn:hover {
        background: var(--error);
        transform: scale(1.1);
    }
    
    /* File Upload Area */
    .file-upload-area {
        background: var(--black);
        border: 2px dashed #333;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.2s;
    }
    
    .file-upload-area:hover {
        border-color: var(--yellow);
        background: rgba(255, 215, 0, 0.05);
    }
    
    .file-upload-area i {
        font-size: 48px;
        color: var(--yellow);
        margin-bottom: 15px;
    }
    
    .file-upload-area p {
        color: var(--text-gray);
        margin-bottom: 15px;
    }
    
    .browse-btn {
        background: transparent;
        border: 1px solid var(--yellow);
        color: var(--yellow);
        padding: 8px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        margin-bottom: 10px;
    }
    
    .browse-btn:hover {
        background: rgba(255, 215, 0, 0.1);
    }
    
    /* Image Preview */
    .image-preview {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        margin-top: 15px;
    }
    
    .preview-item {
        position: relative;
        width: 100px;
        height: 100px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #333;
    }
    
    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .preview-item .remove-preview {
        position: absolute;
        top: 5px;
        right: 5px;
        background: rgba(0,0,0,0.7);
        border: none;
        color: white;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
    }
    
    /* Form Actions */
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid rgba(255, 215, 0, 0.1);
    }
    
    .btn-save {
        background: linear-gradient(135deg, var(--yellow), var(--orange));
        color: var(--black);
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-save:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }
    
    .btn-cancel {
        background: transparent;
        border: 1px solid #333;
        color: var(--text-gray);
        padding: 10px 24px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-cancel:hover {
        border-color: var(--yellow);
        color: var(--yellow);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        
        .form-group.full-width {
            grid-column: span 1;
        }
        
        .form-card-header, .form-card-body {
            padding: 18px;
        }
        
        .form-actions {
            flex-direction: column;
        }
        
        .btn-save, .btn-cancel {
            width: 100%;
            justify-content: center;
        }
        
        .current-images {
            justify-content: center;
        }
    }
</style>

<script>
    // Image preview for new uploads
    const fileInput = document.getElementById('fileInput');
    const imagePreview = document.getElementById('imagePreview');
    const fileUploadArea = document.getElementById('fileUploadArea');
    
    fileUploadArea.addEventListener('click', (e) => {
        if (e.target !== fileUploadArea && !fileUploadArea.contains(e.target)) return;
        fileInput.click();
    });
    
    fileInput.addEventListener('change', function(e) {
        const files = Array.from(e.target.files);
        imagePreview.innerHTML = '';
        
        files.forEach(file => {
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(ev) {
                    const previewItem = document.createElement('div');
                    previewItem.className = 'preview-item';
                    previewItem.innerHTML = `
                        <img src="${ev.target.result}" alt="Preview">
                        <button type="button" class="remove-preview" onclick="this.parentElement.remove()">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    imagePreview.appendChild(previewItem);
                };
                reader.readAsDataURL(file);
            }
        });
    });
    
    // Drag and drop
    fileUploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        fileUploadArea.style.borderColor = 'var(--yellow)';
    });
    
    fileUploadArea.addEventListener('dragleave', (e) => {
        e.preventDefault();
        fileUploadArea.style.borderColor = '#333';
    });
    
    fileUploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        fileUploadArea.style.borderColor = '#333';
        const files = Array.from(e.dataTransfer.files);
        fileInput.files = files;
        fileInput.dispatchEvent(new Event('change'));
    });
    
    // Delete existing image via AJAX
    document.querySelectorAll('.remove-image-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const imageId = this.dataset.imageId;
            const productId = this.dataset.productId;
            
            if (confirm('Are you sure you want to delete this image?')) {
                fetch(`/admin/products/${productId}/images/${imageId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById(`image-${imageId}`).remove();
                        toastr.success('Image deleted successfully');
                    } else {
                        toastr.error('Failed to delete image');
                    }
                })
                .catch(error => {
                    toastr.error('Error deleting image');
                });
            }
        });
    });
</script>
@endsection

@push('scripts')
<script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>
<script>
    ClassicEditor
        .create(document.querySelector('#description'), {
            toolbar: ['heading', '|', 'bold', 'italic', 'link', 'bulletedList', 'numberedList', 'blockQuote'],
            heading: {
                options: [
                    { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                    { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                    { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' }
                ]
            }
        })
        .catch(error => console.error(error));
</script>
@endpush