@extends('layouts.app') {{-- or your layout file --}}

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4>Edit User</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Name --}}
                <div class="mb-3">
                    <label for="name" class="form-label fw-bold">Name</label>
                    <input type="text" name="name" id="name" class="form-control" 
                           value="{{ old('name', $user->name) }}" required>
                    @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Email</label>
                    <input type="email" name="email" id="email" class="form-control" 
                           value="{{ old('email', $user->email) }}" required>
                    @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Phone --}}
                <div class="mb-3">
                    <label for="phone" class="form-label fw-bold">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" 
                           value="{{ old('phone', $user->phone) }}" required>
                    @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Profile Picture --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Profile Picture</label><br>
                    @if($user->profile_pic)
                        <img src="{{ asset('storage/' . $user->profile_pic) }}" width="100" height="100" class="mb-2 rounded">
                        <br>
                    @endif
                    <input type="file" name="profile_pic" class="form-control">
                    <small class="text-muted">Leave blank to keep existing picture.</small>
                    @error('profile_pic') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Resume --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">Resume (PDF/DOC)</label><br>
                    @if($user->resume)
                        <a href="{{ asset('storage/' . $user->resume) }}" target="_blank" class="btn btn-outline-info btn-sm">
                            View Current Resume
                        </a><br><br>
                    @endif
                    <input type="file" name="resume" class="form-control">
                    <small class="text-muted">Leave blank to keep existing resume.</small>
                    @error('resume') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                {{-- Submit --}}
                <div class="text-end">
                    <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
