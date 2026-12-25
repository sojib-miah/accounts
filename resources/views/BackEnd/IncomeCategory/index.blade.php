@extends('BackEnd.Layouts.layout')

@section('title', __('common.income_category_management'))

@section('content')
    <div class="p-5">
        <div class="container-p-y">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
                <h4 class="mb-0">{{ __('common.sales_category_list') }}</h4>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <form action="{{ route('income.category.index') }}" method="GET"
                        class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                        <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="{{ __('common.search_income_category_list') }}">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search me-1"></i>
                            {{ __('common.search') }}
                        </button>
                        @if (request('search'))
                            <a href="{{ route('income.category.index') }}" class="btn btn-secondary">
                                {{ __('common.reset') }}
                            </a>
                        @endif
                    </form>
                    @can('income-category-list-create')
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#addCategoryModal">
                            <i class="fa fa-plus me-1"></i>
                            {{ __('common.add_category') }}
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
                                    <th>{{ __('common.category_name') }}</th>
                                    <th>{{ __('common.type') }}</th>
                                    <th>{{ __('common.status_label') }}</th>
                                    <th>{{ __('common.created_by') }}</th>
                                    <th>{{ __('common.created_at') }}</th>
                                    <th width="150">{{ __('common.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>

                                @forelse($categories as $category)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $category->name }}</td>
                                        <td>
                                            @if ($category->type == 'Income')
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
                                            @if ($category->status == 'Active')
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
                                            {{ $category->creator->name ?? '-' }}
                                        </td>
                                        <td>
                                            {{ $category->created_at->format('d M Y h:i A') }}
                                        </td>
                                        <td>
                                            @can('income-category-list-edit')
                                                <button type="button" class="btn btn-warning btn-sm editBtn"
                                                    data-id="{{ $category->id }}" data-name="{{ $category->name }}"
                                                    data-status="{{ $category->status }}">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                            @endcan
                                            @can('income-category-list-delete')
                                                <form action="{{ route('income.category.destroy', $category->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('{{ __('common.delete_category_confirm') }}')">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">
                                            {{ __('common.no_category_found') }}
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
    {{-- Add Modal --}}
    @include('BackEnd.IncomeCategory.create')
    {{-- Edit Modal --}}
    @include('BackEnd.IncomeCategory.edit')
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.editBtn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.getElementById('edit_name').value = this.dataset.name;
                $('#edit_status').val(this.dataset.status).trigger('change');
                document.getElementById('editCategoryForm').action =
                    "{{ url('/admin/income/category') }}/" + this.dataset.id;
                new bootstrap.Modal(
                    document.getElementById('editCategoryModal')
                ).show();
            });
        });
    </script>

    @if ($errors->add->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('addCategoryModal')).show();
            });
        </script>
    @endif

    @if ($errors->edit->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('editCategoryModal')).show();
            });
        </script>
    @endif
@endpush
