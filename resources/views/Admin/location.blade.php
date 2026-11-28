@extends('layouts.AdminMaster')

@section('content')
<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
      <div>
        <h3 class="fw-bold mb-3">Location Management</h3>
        <h6 class="op-7 mb-2">Register and manage locations mapped to districts</h6>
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
              {{ isset($location) ? 'Update Location' : 'Register New Location' }}
          </div>
          </div>
          <div class="card-body">
            @if(isset($location))
            <form action="{{ route('admin.location.update', $location->id) }}" method="POST">
                @csrf
                @method('PUT')
            @else
            <form action="{{ route('admin.location.store') }}" method="POST">
                @csrf
            @endif
              <div class="form-group mb-3">
                <label for="district_id" class="form-label">Select District</label>
                <select 
                  name="district_id" 
                  id="district_id" 
                  class="form-control form-select @error('district_id') is-invalid @enderror" 
                  required
                >
                  <option value="" disabled
                    {{ !isset($location) && old('district_id') == '' ? 'selected' : '' }}>
                        -- Select District --
                    </option>

                    @foreach($districts as $district)
                        <option value="{{ $district->id }}"
                            {{ old('district_id', isset($location) ? $location->district_id : '') == $district->id ? 'selected' : '' }}>
                            {{ $district->name }}
                        </option>
                    @endforeach
                </select>
                @error('district_id')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>

              <div class="form-group">
                <label for="name" class="form-label">Location Name</label>
                <input 
                  type="text" 
                  name="name" 
                  id="name" 
                  class="form-control @error('name') is-invalid @enderror" 
                  placeholder="e.g., Aluva, Kochi, MG Road"
                  value="{{ old('name', isset($location) ? $location->name : '') }}"
                  required
                />
                @error('name')
                  <span class="invalid-feedback">{{ $message }}</span>
                @enderror
              </div>

              <div class="mt-3">
                @if(isset($location))
                    <button type="submit" class="btn btn-primary btn-round">
                        <i class="fa fa-save me-1"></i> Update Location
                    </button>

                    <a href="{{ route('admin.location.index') }}"
                      class="btn btn-secondary btn-round">
                        Cancel
                    </a>
                @else
                    <button type="submit" class="btn btn-primary btn-round">
                        <i class="fa fa-plus me-1"></i> Register Location
                    </button>
                @endif
            </div>
            </form>
          </div>
        </div>
      </div>

      <!-- Location Listing -->
      <div class="col-md-7">
        <div class="card card-round">
          <div class="card-header d-flex justify-content-between align-items-center">
            <!-- Added a span to hold the dynamic district heading -->
            <div class="card-title mb-0">
              Registered Locations <span id="dynamic_district_heading" class="text-primary fs-5 ms-1"></span>
            </div>
            <div>
              <select id="filter_district" class="form-select form-select-sm w-auto">
                <option value="all">All Districts</option>
                @foreach($districts as $district)
                  <option value="{{ $district->id }}">{{ $district->name }}</option>
                @endforeach
              </select>
            </div>
          </div>
          
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table align-items-center mb-0">
                <thead class="thead-light">
                  <tr>
                    <th>No</th>
                    <th>Location Name</th>
                    <!-- Added ID to the District column header so we can hide/show it -->
                    <th id="th_district">District</th>
                    <th class="text-end">Actions</th>
                  </tr>
                </thead>
                <tbody id="locations_tbody">
                  @forelse($locations as $key => $location)
                    <tr>
                      <td>{{ $key + 1 }}</td>
                      <td><strong>{{ $location->name }}</strong></td>
                      <!-- Initial load displays the district -->
                      <td class="td_district"><span class="badge badge-primary">{{ $location->district->name ?? 'N/A' }}</span></td>
                      <td class="text-end">
                        <a href="{{ route('admin.location.edit', $location->id) }}" class="btn btn-xs btn-label-info">
                          <i class="fa fa-edit"></i> Edit
                        </a>
                      </td>
                    </tr>
                  @empty
                    <tr>
                      <td colspan="4" class="text-center py-3 text-muted" id="empty_state">No locations registered yet.</td>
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

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterSelect = document.getElementById('filter_district');
    const tbody = document.getElementById('locations_tbody');
    const thDistrict = document.getElementById('th_district');
    const dynamicHeading = document.getElementById('dynamic_district_heading');
    
    const csrfToken = '{{ csrf_token() }}';
    const baseUrl = "{{ url('admin/locations') }}"; 

    filterSelect.addEventListener('change', function() {
        const districtId = this.value;
        const districtName = this.options[this.selectedIndex].text;
        const isAll = districtId === 'all';
        
        // 1. Manage UI: Show/Hide Column & Update Heading
        if (isAll) {
            dynamicHeading.innerText = ''; // Clear heading
            thDistrict.style.display = ''; // Show District column header
        } else {
            dynamicHeading.innerText = `(${districtName})`; // Set heading
            thDistrict.style.display = 'none'; // Hide District column header
        }

        // Show loading state, adjusting colspan based on visibility
        const colSpan = isAll ? 4 : 3;
        tbody.innerHTML = `<tr><td colspan="${colSpan}" class="text-center py-3">Loading...</td></tr>`;

        // 2. Fetch filtered data
        fetch(`{{ route('admin.location.index') }}?district_id=${districtId}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            tbody.innerHTML = ''; 
            
            if (data.locations.length === 0) {
                tbody.innerHTML = `<tr><td colspan="${colSpan}" class="text-center py-3 text-muted">No locations found for this district.</td></tr>`;
                return;
            }

            // 3. Populate table
            data.locations.forEach((location, index) => {
                const locDistrictName = location.district ? location.district.name : 'N/A';
                const editUrl = `${baseUrl}/${location.id}/edit`;
                
                const districtTd = isAll ? `<td><span class="badge badge-primary">${locDistrictName}</span></td>` : '';
                
                const tr = `
                    <tr>
                        <td>${index + 1}</td>
                        <td><strong>${location.name}</strong></td>
                        ${districtTd}
                        <td class="text-end">
                            <a href="${editUrl}" class="btn btn-xs btn-label-info">
                                <i class="fa fa-edit"></i> Edit
                            </a>
                        </td>
                    </tr>
                `;
                tbody.insertAdjacentHTML('beforeend', tr);
            });
        })
        .catch(error => {
            console.error('Error fetching locations:', error);
            tbody.innerHTML = `<tr><td colspan="${colSpan}" class="text-center py-3 text-danger">An error occurred while loading data.</td></tr>`;
        });
    });
});
</script>
@endsection