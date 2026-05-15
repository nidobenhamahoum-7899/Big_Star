@extends('layouts.admin')

@section('title', 'Edit User')
@section('header', 'Edit User: ' . $user->name)

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Edit User Information</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email Address *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Phone Number</label>
                    <input type="tel" name="tel" class="form-control @error('tel') is-invalid @enderror" 
                           value="{{ old('tel', $user->tel) }}">
                    @error('tel')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control">
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Admin Status</label>
                    <select name="is_admin" class="form-control">
                        <option value="0" {{ $user->is_admin == 0 ? 'selected' : '' }}>Regular User</option>
                        <option value="1" {{ $user->is_admin == 1 ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Wilaya</label>
                    <select name="wilaya_id" class="form-select" id="wilaya_id">
                        <option value="">Select Wilaya</option>
                        @foreach($wilayas as $wilaya)
                            <option value="{{ $wilaya->id }}" {{ old('wilaya_id', $user->wilaya_id) == $wilaya->id ? 'selected' : '' }}>
                                {{ $wilaya->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label class="form-label">Commune</label>
                    <select name="commune_id" class="form-select" id="commune_id">
                        <option value="">Select Commune</option>
                        @if($user->commune)
                            <option value="{{ $user->commune->id }}" selected>{{ $user->commune->name }}</option>
                        @endif
                    </select>
                </div>
            </div>
            
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update User
                </button>
                <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-info">
                    <i class="fas fa-eye"></i> View Profile
                </a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#wilaya_id').on('change', function() {
        var wilayaId = $(this).val();
        if (wilayaId) {
            $.ajax({
                url: '/api/communes/' + wilayaId,
                type: 'GET',
                success: function(data) {
                    $('#commune_id').empty();
                    $('#commune_id').append('<option value="">Select Commune</option>');
                    $.each(data, function(key, value) {
                        $('#commune_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                    });
                }
            });
        }
    });
</script>
@endpush