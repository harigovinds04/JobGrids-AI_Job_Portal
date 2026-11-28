@extends('layouts.AdminMaster')

@section('content')
<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">District Management</h3>
        <h6 class="op-7 mb-2">Register and manage districts in Kerala</h6>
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
            <div class="card-title">Register New District</div>
          </div>
          <div class="card-body">
            @if(isset($district))
            <form action="{{ route('admin.district.update', $district->id) }}" method="POST">
                @csrf
                @method('PUT')
            @else
            <form action="{{ route('admin.district.store') }}" method="POST">
                @csrf
            @endif

            <div class="form-group">
                <label for="name" class="form-label">District Name</label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    placeholder="e.g., Ernakulam"
                    value="{{ old('name', isset($district) ? $district->name : '') }}"
                    required>
                @error('name')
                    <span class="invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="mt-3">

            @if(isset($district))

            <button type="submit" class="btn btn-primary btn-round">
                <i class="fa fa-save"></i> Update District
            </button>

            <a href="{{ route('admin.district.index') }}"
              class="btn btn-secondary btn-round">
                Cancel
            </a>

            @else

            <button type="submit" class="btn btn-primary btn-round">
                <i class="fa fa-plus"></i> Register District
            </button>

            @endif

            </div>

            </form>
          </div>
        </div>
      </div>

      <!-- District Listing -->
      <div class="col-md-7">
        <div class="card card-round">
          <div class="card-header">
            <div class="card-title">Registered Districts</div>
          </div>
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table align-items-center mb-0">
                <thead class="thead-light">
                  <tr>
                    <th>No</th>
                    <th>District Name</th>
                    <th>Total Locations</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($districts as $key => $district)
                    <tr>
                      <td>{{ $key + 1 }}</td>
                      <td><strong>{{ $district->name }}</strong></td>
                      <td><span class="badge badge-info">{{ $district->locations_count }}</span></td>
                      <td class="text-end">
                        <a href="{{ route('admin.district.edit', $district->id) }}" class="btn btn-xs btn-label-info">
                          <i class="fa fa-edit"></i> Edit
                        </a>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" class="text-center py-3 text-muted">No districts registered yet.</td>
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