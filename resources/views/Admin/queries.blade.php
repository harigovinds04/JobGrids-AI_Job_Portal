@extends('layouts.AdminMaster')

@section('content')

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Queries</h3>
            <p class="text-muted mb-0">Manage customer queries and messages</p>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Submitted</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($queries as $query)

                            <tr>
                                <td>{{ $query->id }}</td>

                                <td>
                                    <strong>{{ $query->name }}</strong>
                                </td>

                                <td>
                                    <a href="mailto:{{ $query->email }}">
                                        {{ $query->email }}
                                    </a>
                                </td>

                                <td>
                                    {{ $query->phone }}
                                </td>

                                <td>
                                    {{ Str::limit($query->subject, 35) }}
                                </td>

                                <td>
                                    @if($query->status == 'Replied')
                                        <span class="badge bg-success">
                                            Replied
                                        </span>
                                    @elseif($query->status == 'Closed')
                                        <span class="badge bg-secondary">
                                            Closed
                                        </span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                <td>
                                    {{ $query->created_at->format('d M Y, h:i A') }}
                                </td>

                                <td class="text-center">

                                    <a href="{{ route('admin.queries.show', $query->id) }}"
                                       class="btn btn-sm btn-primary">
                                        View
                                    </a>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <p class="text-muted mb-0">
                                        No queries found.
                                    </p>
                                </td>
                            </tr>

                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="mt-3">
                {{ $queries->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
