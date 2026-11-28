@extends('layouts.AdminMaster')

@section('content')
<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">Category Management</h3>
        <h6 class="op-7 mb-2">Register, pause, resume, and manage categories in the system</h6>
      </div>
    </div>

    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="row">
      <!-- Registration Form -->
      <div class="col-md-5">
        <div class="card card-round">
          <div class="card-header">
            <div class="card-title">
                {{ isset($category) ? 'Update Category' : 'Register New Category' }}
            </div>
          </div>
          <div class="card-body">
            @if(isset($category))
              <form action="{{ route('admin.category.update', $category->category_id) }}" method="POST">
                  @csrf
                  @method('PUT')
              @else
              <form action="{{ route('admin.category.store') }}" method="POST">
                  @csrf
              @endif
              <div class="form-group">
                <label for="name" class="form-label">Category Name</label>
                <input 
                  type="text" 
                  name="category_name" 
                  id="name" 
                  class="form-control @error('category_name') is-invalid @enderror" 
                  placeholder="e.g., Information Technology, Healthcare"
                  value="{{ old('category_name', isset($category) ? $category->category_name : '') }}"
                  required
                />
                @error('category_name')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>
              <div class="mt-3">
                @if(isset($category))
                    <button type="submit" class="btn btn-primary btn-round">
                        <i class="fa fa-save me-1"></i> Update Category
                    </button>

                    <a href="{{ route('admin.category.index') }}"
                      class="btn btn-secondary btn-round">
                        Cancel
                    </a>
                @else
                    <button type="submit" class="btn btn-primary btn-round">
                        <i class="fa fa-plus me-1"></i> Register Category
                    </button>
                @endif
            </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Category Listing -->
      <div class="col-md-7">
        <div class="card card-round">
          <div class="card-header">
            <div class="card-title">Registered Categories</div>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table align-items-center mb-0">
                <thead class="thead-light">
                  <tr>
                    <th>No</th>
                    <th>Category Name</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($categories as $key => $cat)
                    <tr>
                      <td>{{ $key + 1 }}</td>
                      <td>
                        <strong>{{ $cat->category_name }}</strong>
                        @if($cat->status === 'paused')
                          <span class="badge bg-warning-subtle text-warning d-inline-block ms-1" style="font-size: 0.7rem;">Paused</span>
                        @endif
                      </td>
                      <td>
                        @if($cat->status === 'paused')
                          <span class="badge badge-warning text-dark"><i class="fa fa-pause-circle me-1"></i> Paused</span>
                        @else
                          <span class="badge badge-success"><i class="fa fa-check-circle me-1"></i> Active</span>
                        @endif
                      </td>
                      <td class="text-end">
                        <div class="d-inline-flex gap-1 align-items-center justify-content-end">
                          <a href="{{ route('admin.category.edit', $cat->category_id) }}" class="btn btn-xs btn-label-info" title="Edit Category">
                            <i class="fa fa-edit"></i> Edit
                          </a>
                          <form action="{{ route('admin.category.toggle-status', $cat->category_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to {{ $cat->status === 'paused' ? 'resume' : 'pause' }} this category?');">
                            @csrf
                            @method('PATCH')
                            @if($cat->status === 'paused')
                              <button type="submit" class="btn btn-xs btn-label-success" title="Resume category">
                                <i class="fa fa-play me-1"></i> Resume
                              </button>
                            @else
                              <button type="submit" class="btn btn-xs btn-label-warning" title="Pause category">
                                <i class="fa fa-pause me-1"></i> Pause
                              </button>
                            @endif
                          </form>
                        </div>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" class="text-center py-3 text-muted">No categories registered yet.</td>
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
</div>
@endsection
