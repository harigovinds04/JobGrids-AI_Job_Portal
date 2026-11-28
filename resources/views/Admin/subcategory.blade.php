@extends('layouts.AdminMaster')

@section('content')
<div class="container">
    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-3">SubCategory Management</h3>
                <h6 class="op-7 mb-2">Register, pause, resume, and manage subcategories</h6>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="row">
            <!-- Registration / Edit Form -->
            <div class="col-md-5">
                <div class="card card-round">
                    <div class="card-header">
                        <div class="card-title">
                            {{ isset($subcategory) ? 'Update SubCategory' : 'Register New SubCategory' }}
                        </div>
                    </div>                                
                    <div class="card-body">
                        @if(isset($subcategory))
                            <form action="{{ route('admin.subcategory.update', $subcategory->subcategory_id) }}" method="POST">
                                @csrf
                                @method('PUT')
                        @else
                            <form action="{{ route('admin.subcategory.store') }}" method="POST">
                                @csrf
                        @endif
                            <div class="form-group mb-3">
                                <label for="category_id" class="form-label">Select Category</label>
                                <select name="category_id" id="category_id"
                                    class="form-control form-select @error('category_id') is-invalid @enderror"
                                    required>
                                    <option value="" disabled {{ !isset($subcategory) ? 'selected' : '' }}>-- Select Category --</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->category_id }}"
                                            {{ old('category_id', isset($subcategory) ? $subcategory->category_id : '') == $cat->category_id ? 'selected' : '' }}>
                                            {{ $cat->category_name }} {{ $cat->status === 'paused' ? '(Category Paused)' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="name" class="form-label">SubCategory Name</label>
                                <input type="text" name="subcategory_name" id="name"
                                    class="form-control @error('subcategory_name') is-invalid @enderror"
                                    placeholder="e.g., Web Development, Graphic Design"
                                    value="{{ old('subcategory_name', isset($subcategory) ? $subcategory->subcategory_name : '') }}" required />
                                @error('subcategory_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="mt-3">
                                @if(isset($subcategory))
                                    <button type="submit" class="btn btn-primary btn-round">
                                        <i class="fa fa-save me-1"></i> Update SubCategory
                                    </button>

                                    <a href="{{ route('admin.subcategory.index') }}"
                                      class="btn btn-secondary btn-round">
                                        Cancel
                                    </a>
                                @else
                                    <button type="submit" class="btn btn-primary btn-round">
                                        <i class="fa fa-plus me-1"></i> Register SubCategory
                                    </button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- SubCategory Listing -->
            <div class="col-md-7">
                <div class="card card-round">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="card-title mb-0">
                            Registered SubCategories
                            <span id="dynamic_category_heading" class="text-primary fs-5 ms-1"></span>
                        </div>
                        <div>
                            <select id="filter_category" class="form-select form-select-sm w-auto">
                                <option value="all">All Categories</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->category_id }}">
                                        {{ $cat->category_name }} {{ $cat->status === 'paused' ? '(Paused)' : '' }}
                                    </option>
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
                                        <th>SubCategory Name</th>
                                        <th id="th_category">Category</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="locations_tbody">
                                    @forelse ($subcategories as $key => $subcat)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <strong>{{ $subcat->subcategory_name }}</strong>
                                            </td>
                                            <td class="td_category">
                                                <span class="badge badge-primary">
                                                    {{ $subcat->category->category_name ?? 'N/A' }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($subcat->status === 'paused')
                                                    <span class="badge badge-warning text-dark"><i class="fa fa-pause-circle me-1"></i> Paused</span>
                                                @else
                                                    <span class="badge badge-success"><i class="fa fa-check-circle me-1"></i> Active</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="d-inline-flex gap-1 align-items-center justify-content-end">
                                                    <a href="{{ route('admin.subcategory.edit', $subcat->subcategory_id) }}"
                                                        class="btn btn-xs btn-label-info" title="Edit SubCategory">
                                                        <i class="fa fa-edit"></i> Edit
                                                    </a>
                                                    <form action="{{ route('admin.subcategory.toggle-status', $subcat->subcategory_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to {{ $subcat->status === 'paused' ? 'resume' : 'pause' }} this subcategory?');">
                                                        @csrf
                                                        @method('PATCH')
                                                        @if($subcat->status === 'paused')
                                                            <button type="submit" class="btn btn-xs btn-label-success" title="Resume subcategory">
                                                                <i class="fa fa-play me-1"></i> Resume
                                                            </button>
                                                        @else
                                                            <button type="submit" class="btn btn-xs btn-label-warning" title="Pause subcategory">
                                                                <i class="fa fa-pause me-1"></i> Pause
                                                            </button>
                                                        @endif
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-3 text-muted" id="empty_state">
                                                No subcategories registered yet.
                                            </td>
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

        const filterSelect = document.getElementById('filter_category');
        const tbody = document.getElementById('locations_tbody');
        const thCategory = document.getElementById('th_category');
        const dynamicHeading = document.getElementById('dynamic_category_heading');

        const csrfToken = '{{ csrf_token() }}';
        const baseUrl = "{{ url('admin/subcategory') }}";

        filterSelect.addEventListener('change', function() {

            const categoryId = this.value;
            const categoryName = this.options[this.selectedIndex].text;
            const isAll = categoryId === 'all';

            // Update heading and category column
            if (isAll) {
                dynamicHeading.innerText = '';
                thCategory.style.display = '';
            } else {
                dynamicHeading.innerText = `(${categoryName})`;
                thCategory.style.display = 'none';
            }

            const colSpan = isAll ? 5 : 4;

            tbody.innerHTML = `
                <tr>
                    <td colspan="${colSpan}" class="text-center py-3">
                        Loading...
                    </td>
                </tr>
            `;

            fetch(`{{ route('admin.subcategory.index') }}?category_id=${categoryId}`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {

                    tbody.innerHTML = '';

                    if (!data.subcategories || data.subcategories.length === 0) {
                        tbody.innerHTML = `
                            <tr>
                                <td colspan="${colSpan}" class="text-center py-3 text-muted">
                                    No subcategories found.
                                </td>
                            </tr>
                        `;
                        return;
                    }

                    data.subcategories.forEach((subcategory, index) => {

                        const categoryTd = isAll
                            ? `<td class="td_category">
                                   <span class="badge badge-primary">
                                       ${subcategory.category ? subcategory.category.category_name : 'N/A'}
                                   </span>
                               </td>`
                            : '';

                        const editUrl = `${baseUrl}/${subcategory.subcategory_id}/edit`;
                        const toggleUrl = `${baseUrl}/${subcategory.subcategory_id}/toggle-status`;
                        const isPaused = (subcategory.status === 'paused');

                        const statusBadge = isPaused
                            ? `<span class="badge badge-warning text-dark"><i class="fa fa-pause-circle me-1"></i> Paused</span>`
                            : `<span class="badge badge-success"><i class="fa fa-check-circle me-1"></i> Active</span>`;

                        const toggleBtnHtml = isPaused
                            ? `<button type="submit" class="btn btn-xs btn-label-success" title="Resume subcategory">
                                   <i class="fa fa-play me-1"></i> Resume
                               </button>`
                            : `<button type="submit" class="btn btn-xs btn-label-warning" title="Pause subcategory">
                                   <i class="fa fa-pause me-1"></i> Pause
                               </button>`;

                        const confirmMsg = isPaused
                            ? 'Are you sure you want to resume this subcategory?'
                            : 'Are you sure you want to pause this subcategory?';

                        const tr = `
                            <tr>
                                <td>${index + 1}</td>
                                <td>
                                    <strong>${subcategory.subcategory_name}</strong>
                                </td>
                                ${categoryTd}
                                <td>
                                    ${statusBadge}
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-1 align-items-center justify-content-end">
                                        <a href="${editUrl}" class="btn btn-xs btn-label-info" title="Edit SubCategory">
                                            <i class="fa fa-edit"></i> Edit
                                        </a>
                                        <form action="${toggleUrl}" method="POST" class="d-inline" onsubmit="return confirm('${confirmMsg}');">
                                            <input type="hidden" name="_token" value="${csrfToken}">
                                            <input type="hidden" name="_method" value="PATCH">
                                            ${toggleBtnHtml}
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        `;

                        tbody.insertAdjacentHTML('beforeend', tr);
                    });

                })
                .catch(error => {
                    console.error('Error fetching subcategories:', error);

                    tbody.innerHTML = `
                        <tr>
                            <td colspan="${colSpan}" class="text-center py-3 text-danger">
                                An error occurred while loading data.
                            </td>
                        </tr>
                    `;
                });
        });

    });
</script>
@endsection
