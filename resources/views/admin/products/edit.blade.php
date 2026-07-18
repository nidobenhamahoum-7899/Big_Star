@extends('layouts.admin')

@section('title', 'تعديل المنتج')
@section('header', 'تعديل المنتج: ' . $product->nom_produit)

@section('content')
<div class="max-w-4xl mx-auto">
    
    <!-- ================= EDIT FORM ================= -->
    <div class="bg-[#181818] border border-gray-800 rounded-2xl p-6 md:p-8 shadow-lg relative overflow-hidden">
        <div class="absolute top-0 left-0 right-0 h-[2px] bg-gradient-to-r from-transparent via-gray-400 to-transparent opacity-30"></div>
        
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6 text-right">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Product Name -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">اسم المنتج <span class="text-red-400">*</span></label>
                    <input type="text" name="nom_produit" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('nom_produit') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                           value="{{ old('nom_produit', $product->nom_produit) }}" required>
                    @error('nom_produit')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Category -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">الفئة <span class="text-red-400">*</span></label>
                    <select name="categorie_id" 
                            class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition appearance-none @error('categorie_id') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                            required>
                        <option value="">اختر الفئة</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                                {{ old('categorie_id', $product->categorie_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->nom }}
                            </option>
                        @endforeach
                    </select>
                    @error('categorie_id')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Price -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">السعر (د.ج) <span class="text-red-400">*</span></label>
                    <input type="number" step="0.01" name="prix" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('prix') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                           value="{{ old('prix', $product->prix) }}" required>
                    @error('prix')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                </div>
                
                <!-- Stock Quantity -->
                <div>
                    <label class="block text-sm font-bold text-gray-300 mb-2">كمية المخزون <span class="text-red-400">*</span></label>
                    <input type="number" name="nb_rest" 
                           class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('nb_rest') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                           value="{{ old('nb_rest', $product->nb_rest) }}" required>
                    @error('nb_rest')
                        <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <!-- Description -->
            <div>
                <label class="block text-sm font-bold text-gray-300 mb-2">الوصف <span class="text-red-400">*</span></label>
                <textarea name="description" id="description" 
                          class="w-full bg-[#0c0c0c] border border-gray-700 rounded-xl py-3 px-4 text-gray-300 placeholder-gray-600 focus:outline-none focus:border-gray-500 focus:ring-1 focus:ring-gray-500 transition @error('description') border-red-500 focus:border-red-500 focus:ring-red-500 @enderror" 
                          rows="5" required>{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <div class="text-sm text-red-400 mt-1">{{ $message }}</div>
                @enderror
            </div>
            
            <!-- Current Images Grid -->
            @if($product->images->count() > 0)
            <div>
                <label class="block text-sm font-bold text-gray-300 mb-3">الصور الحالية</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @foreach($product->images as $image)
                        <div id="image-{{ $image->id }}" class="group relative bg-[#0c0c0c] border border-gray-700 rounded-xl overflow-hidden hover:border-gray-500 transition duration-300">
                            <img src="{{ asset('storage/' . $image->image_path) }}" 
                                 class="w-full h-32 object-cover" alt="Product Image">
                            <div class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition duration-300 flex items-center justify-center">
                                <button type="button" class="delete-image px-3 py-1.5 border border-red-900/50 text-xs font-bold rounded-lg text-red-400 bg-transparent hover:bg-red-900/20 hover:text-red-300 hover:border-red-800 transition-all duration-300" 
                                        data-image-id="{{ $image->id }}" data-product-id="{{ $product->id }}">
                                    <i class="fas fa-trash mr-1"></i> حذف
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
            
            <!-- Add New Images -->
            <div>
                <label class="block text-sm font-bold text-gray-300 mb-2">إضافة صور جديدة</label>
                <div class="relative border-2 border-dashed border-gray-700 rounded-xl p-6 hover:border-gray-500 transition cursor-pointer bg-[#0c0c0c]">
                    <input type="file" name="images[]" id="newImages" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" multiple accept="image/*">
                    <div class="text-center">
                        <i class="fas fa-cloud-upload-alt text-3xl text-gray-500 mb-2"></i>
                        <p class="text-sm text-gray-400">اضغط أو اسحب الصور هنا</p>
                        <p class="text-xs text-gray-500 mt-1">يمكنك اختيار عدة صور (JPEG, PNG, JPG, GIF). الحد الأقصى 2 ميجابايت لكل صورة.</p>
                    </div>
                </div>
                <!-- Preview Container for new images -->
                <div id="imagePreviewContainer" class="hidden mt-4">
                    <label class="block text-sm font-bold text-gray-300 mb-2">معاينة الصور الجديدة</label>
                    <div id="imagePreview" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4"></div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row-reverse gap-3 pt-4 border-t border-gray-800/50 mt-6">
                <button type="submit" class="flex-1 sm:flex-none px-8 py-3 bg-gradient-to-r from-gray-200 to-gray-400 text-black font-bold rounded-xl hover:from-gray-100 hover:to-gray-300 transition shadow-lg transform hover:scale-[1.02] duration-200">
                    <i class="fas fa-save mr-2"></i> تحديث المنتج
                </button>
                <a href="{{ route('admin.products.index') }}" class="flex-1 sm:flex-none px-8 py-3 border border-gray-700 text-gray-400 font-bold rounded-xl hover:bg-gray-900 hover:text-white transition text-center">
                    إلغاء
                </a>
            </div>
        </form>
    </div>

</div>

@endsection

@push('scripts')
<!-- jQuery, CKEditor, and Toastr -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/38.0.1/classic/ckeditor.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    // Initialize CKEditor with Dark Theme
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
        .then(editor => {
            const editorElement = editor.ui.view.editable.element;
            editorElement.style.backgroundColor = '#0c0c0c';
            editorElement.style.color = '#d1d5db';
            editorElement.style.borderColor = '#374151';
            editorElement.style.borderRadius = '0.75rem';
            editorElement.style.padding = '1rem';
            
            const toolbar = document.querySelector('.ck-toolbar');
            if(toolbar) {
                toolbar.style.backgroundColor = '#181818';
                toolbar.style.borderColor = '#374151';
                toolbar.style.borderRadius = '0.75rem 0.75rem 0 0';
            }
        })
        .catch(error => console.error(error));

    // Preview new images before upload
    $('#newImages').on('change', function() {
        const previewContainer = $('#imagePreview');
        previewContainer.empty();
        
        const files = this.files;
        
        if (files.length > 0) {
            $('#imagePreviewContainer').removeClass('hidden');
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewContainer.append(`
                        <div class="bg-[#0c0c0c] border border-gray-700 rounded-xl overflow-hidden relative">
                            <img src="${e.target.result}" class="w-full h-32 object-cover">
                            <div class="absolute bottom-0 left-0 right-0 bg-black/70 p-1 text-center">
                                <small class="text-gray-300 text-[10px] truncate block">${file.name}</small>
                            </div>
                        </div>
                    `);
                }
                reader.readAsDataURL(file);
            }
        } else {
            $('#imagePreviewContainer').addClass('hidden');
        }
    });
    
    // Delete image via AJAX
    $('.delete-image').on('click', function() {
        const imageId = $(this).data('image-id');
        const productId = $(this).data('product-id');
        const button = $(this);
        
        if (confirm('هل أنت متأكد من حذف هذه الصورة؟')) {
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
                        toastr.success('تم حذف الصورة بنجاح');
                    } else {
                        toastr.error('فشل حذف الصورة');
                    }
                },
                error: function() {
                    toastr.error('حدث خطأ أثناء حذف الصورة');
                }
            });
        }
    });

    // Configure Toastr for dark mode
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "5000"
    };
</script>
@endpush

@push('styles')
<style>
    /* CKEditor Dark Mode Overrides */
    .ck.ck-editor__top .ck-sticky-panel .ck-toolbar {
        background: #181818 !important;
        border-color: #374151 !important;
    }
    .ck.ck-editor__main .ck-editor__editable {
        background: #0c0c0c !important;
        border-color: #374151 !important;
        color: #d1d5db !important;
    }
    .ck.ck-editor__main .ck-editor__editable.ck-focused {
        border-color: #6b7280 !important;
        box-shadow: 0 0 0 1px #6b7280 !important;
    }
    .ck.ck-list {
        background: #181818 !important;
        border-color: #374151 !important;
        color: #d1d5db !important;
    }
    .ck.ck-list__item .ck-button:hover {
        background: #374151 !important;
    }
    .ck.ck-button.ck-on {
        background: #374151 !important;
        color: #f9fafb !important;
    }
    .ck.ck-button {
        color: #d1d5db !important;
    }
    .ck.ck-button:hover {
        background: #1f2937 !important;
    }
</style>
@endpush