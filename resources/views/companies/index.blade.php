@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header" style="background-color: #FF6B4A; color: white;">
                    <h4 class="mb-0">Companies</h4>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="mb-3">
                        <a href="{{ route('companies.create') }}" class="btn btn-primary" style="background-color: #FF6B4A; border-color: #FF6B4A;">Add New Company</a>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr style="color: #999;">
                                    <th>NAME</th>
                                    <th>EMAIL</th>
                                    <th>WEBSITE</th>
                                    <th>ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($companies as $company)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($company->logo)
                                                    <img src="{{ asset('storage/' . $company->logo) }}"
                                                         alt="{{ $company->name }}"
                                                         class="me-3 rounded"
                                                         style="width: 50px; height: 50px; object-fit: cover;">
                                                @else
                                                    <div class="me-3 rounded bg-secondary d-flex align-items-center justify-content-center"
                                                         style="width: 50px; height: 50px; color: white;">
                                                        {{ strtoupper(substr($company->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                                <span>{{ $company->name }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $company->email ?? '-' }}</td>
                                        <td>
                                            @if($company->website)
                                                <a href="{{ $company->website }}" target="_blank">{{ $company->website }}</a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('companies.edit', $company) }}" class="text-primary me-3">Edit</a>
                                            <button type="button"
                                                    class="btn btn-link text-danger p-0"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#deleteModal{{ $company->id }}">
                                                Delete
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- Delete Confirmation Modal -->
                                    <div class="modal fade" id="deleteModal{{ $company->id }}" tabindex="-1" aria-labelledby="deleteModalLabel{{ $company->id }}" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="deleteModalLabel{{ $company->id }}">Confirm Delete</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p>Are you sure you want to delete <strong>{{ $company->name }}</strong>?</p>
                                                    <p class="text-muted mb-0">This action cannot be undone.</p>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                    <form action="{{ route('companies.destroy', $company) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No companies found. Create your first company!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
