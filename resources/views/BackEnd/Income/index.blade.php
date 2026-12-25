@extends('BackEnd.Layouts.layout')

@section('title', __('common.item_list_management'))

@section('content')
    <div class="p-5">
        <div class="container-p-y">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
                <h4 class="mb-0">
                    {{ __('common.item_list') }}
                </h4>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <form action="{{ route('income.index') }}" method="GET"
                        class="d-flex flex-wrap justify-content-center align-items-center gap-2">

                        <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="{{ __('common.search_income_list') }}">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search me-1"></i>
                            {{ __('common.search') }}
                        </button>

                        @if (request('search'))
                            <a href="{{ route('income.index') }}" class="btn btn-secondary">
                                {{ __('common.reset') }}
                            </a>
                        @endif

                    </form>
                    @can('income-list-create')
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAccountHeadModal">
                            <i class="fa fa-plus me-1"></i>
                            {{ __('common.add_item') }}
                        </button>
                    @endcan
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead>
                                <tr>
                                    <th width="60">{{ __('common.sn') }}</th>
                                    <th>{{ __('common.category') }}</th>
                                    <th>{{ __('common.item_description') }}</th>
                                    <th>{{ __('common.type') }}</th>
                                    <th>{{ __('common.status_label') }}</th>
                                    <th>{{ __('common.created_by') }}</th>
                                    <th>{{ __('common.created_at') }}</th>
                                    <th width="150">{{ __('common.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($accountHeads as $head)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $head->category->name ?? '-' }}</td>
                                        <td>{{ $head->name }}</td>
                                        <td>
                                            @if ($head->type == 'Income')
                                                <span class="badge bg-success">
                                                    {{ __('common.income') }}
                                                </span>
                                            @else
                                                <span class="badge bg-danger">
                                                    {{ __('common.expense') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($head->status == 'Active')
                                                <span class="badge bg-success">
                                                    {{ __('common.active') }}
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    {{ __('common.inactive') }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $head->creator->name ?? '-' }}
                                        </td>
                                        <td>
                                            {{ $head->created_at->format('d M Y h:i A') }}
                                        </td>
                                        <td>
                                            @can('income-list-edit')
                                                <button class="btn btn-warning btn-sm editBtn" data-id="{{ $head->id }}"
                                                    data-category="{{ $head->category_id }}" data-name="{{ $head->name }}"
                                                    data-status="{{ $head->status }}">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                            @endcan
                                            @can('income-list-delete')
                                                <form action="{{ route('income.destroy', $head->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm"
                                                        onclick="return confirm(@json(__('messages.delete_income')))">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            {{ __('common.no_income_found') }}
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
    @include('BackEnd.Income.create')
    @include('BackEnd.Income.edit')
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.editBtn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                $('#edit_category_id').val(this.dataset.category).trigger('change');
                document.getElementById('edit_name').value = this.dataset.name;
                $('#edit_status').val(this.dataset.status).trigger('change');
                document.getElementById('editAccountHeadForm').action =
                    "{{ url('/admin/income') }}/" + this.dataset.id;
                new bootstrap.Modal(
                    document.getElementById('editAccountHeadModal')
                ).show();
            });
        });
    </script>

    @if ($errors->add->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('addAccountHeadModal')).show();
            });
        </script>
    @endif

    @if ($errors->edit->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('editAccountHeadModal')).show();
            });
        </script>
    @endif
@endpush
