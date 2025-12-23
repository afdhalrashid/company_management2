@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #FF6B4A; color: white;">
                    <h4 class="mb-0">Edit Company</h4>
                    <div>
                        <a href="{{ route('companies.index') }}" class="btn btn-light me-2" style="background-color: #FF6B4A; color: white; border: 2px solid white;">Cancel</a>
                        <button type="submit" form="company-form" class="btn btn-light" style="background-color: #FF6B4A; color: white; border: 2px solid white;">Save</button>
                    </div>
                </div>

                <div class="card-body">
                    <h6 class="text-uppercase text-muted mb-3" style="font-weight: 600; font-size: 0.875rem;">COMPANY INFORMATION</h6>
                    <form id="company-form" action="{{ route('companies.update', $company) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">Name</label>
                            <input type="text"
                                   class="form-control @error('name') is-invalid @enderror"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $company->name) }}"
                                   required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email address</label>
                            <input type="email"
                                   class="form-control @error('email') is-invalid @enderror"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $company->email) }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="logo" class="form-label">Logo</label>
                                <input type="file"
                                       class="form-control @error('logo') is-invalid @enderror"
                                       id="logo"
                                       name="logo"
                                       accept="image/*">
                                @error('logo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="website" class="form-label">Website</label>
                                <input type="url"
                                       class="form-control @error('website') is-invalid @enderror"
                                       id="website"
                                       name="website"
                                       value="{{ old('website', $company->website) }}"
                                       placeholder="https://example.com">
                                @error('website')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @if($company->logo)
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Current Logo</label>
                                <div>
                                    <img src="{{ asset('storage/' . $company->logo) }}"
                                         alt="{{ $company->name }}"
                                         class="img-thumbnail"
                                         style="max-width: 200px; height: auto; cursor: pointer;"
                                         data-bs-toggle="modal"
                                         data-bs-target="#logoModal">
                                    <small class="d-block text-muted mt-1">Click to view larger</small>
                                </div>
                            </div>
                        </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Logo Modal -->
@if($company->logo)
<div class="modal fade" id="logoModal" tabindex="-1" aria-labelledby="logoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="logoModalLabel">{{ $company->name }} - Logo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img src="{{ asset('storage/' . $company->logo) }}"
                     alt="{{ $company->name }}"
                     class="img-fluid"
                     style="max-height: 70vh;">
            </div>
        </div>
    </div>
</div>
@endif

@endsection
