@extends('layouts.admin')

@section('title', 'Add Category')
@section('header', 'Add New Category')

@section('content')
<div class="category-form-container">
    <div class="form-card">
        <div class="form-card-header">
            <h5><i class="fas fa-plus-circle"></i> Create New Category</h5>
            <p>Fill in the details below to add a new product category</p>
        </div>
        <div class="form-card-body">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Category Name <span class="required">*</span></label>
                    <div class="input-icon">
                        <i class="fas fa-tag"></i>
                        <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror" 
                               value="{{ old('nom') }}" placeholder="Enter category name" required autofocus>
                    </div>
                    @error('nom')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label">Description</label>
                    <div class="input-icon">
                        <i class="fas fa-align-left"></i>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                                  rows="5" placeholder="Enter category description (optional)">{{ old('description') }}</textarea>
                    </div>
                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <small class="form-hint">Optional. Provide a brief description of the category to help customers understand what products they'll find here.</small>
                </div>
                
                <!-- Tips Box -->
                <div class="tips-box">
                    <i class="fas fa-lightbulb"></i>
                    <div>
                        <strong>Tips for creating categories:</strong>
                        <ul>
                            <li>Use clear and descriptive names</li>
                            <li>Keep category names short (1-3 words)</li>
                            <li>Add a description to help with SEO</li>
                            <li>Categories can be organized by gender, type, or season</li>
                        </ul>
                    </div>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i> Create Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn-cancel">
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
        --danger: #f44336;
        --info: #2196F3;
    }
    
    .category-form-container {
        max-width: 800px;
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
    
    .form-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 20px;
    }
    
    .form-label {
        color: var(--white);
        font-size: 13px;
        font-weight: 500;
    }
    
    .required {
        color: var(--danger);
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
    
    textarea.form-control {
        padding: 10px 15px 10px 40px;
        min-height: 120px;
        resize: vertical;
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
    
    .form-hint {
        color: var(--text-gray);
        font-size: 11px;
        margin-top: 5px;
        display: block;
    }
    
    .error-message {
        color: var(--danger);
        font-size: 12px;
        margin-top: 5px;
    }
    
    /* Tips Box */
    .tips-box {
        background: rgba(33, 150, 243, 0.08);
        border: 1px solid rgba(33, 150, 243, 0.2);
        border-radius: 12px;
        padding: 15px 20px;
        margin: 20px 0;
        display: flex;
        gap: 15px;
    }
    
    .tips-box i {
        font-size: 24px;
        color: var(--info);
        margin-top: 2px;
    }
    
    .tips-box strong {
        color: var(--info);
        font-size: 13px;
        display: block;
        margin-bottom: 8px;
    }
    
    .tips-box ul {
        margin: 0;
        padding-left: 20px;
    }
    
    .tips-box li {
        color: var(--text-gray);
        font-size: 12px;
        margin-bottom: 4px;
    }
    
    .tips-box li:last-child {
        margin-bottom: 0;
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
        
        .tips-box {
            flex-direction: column;
        }
        
        .tips-box i {
            margin-bottom: 5px;
        }
    }
</style>
@endsection