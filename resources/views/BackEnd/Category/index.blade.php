@extends('BackEnd.Layouts.layout')

@section('title', __('common.expense_category_management'))

@section('content')
    <div class="p-5">
        <div class="container-p-y">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><i class="fa-solid fa-list-ul me-2"></i> {{ __('common.expense_category_list') }}</h4>
                <div class="d-flex align-items-center gap-2">
                    <form action="{{ route('category.index') }}" method="GET"
                        class="d-flex justify-content-center align-items-center gap-2">
                        <div style="width: 200px;">
                            <select name="company_id" class="form-select select2 w-100">
                                <option value="">{{ __('common.select_company') }}</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}"
                                        {{ request('company_id') == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="{{ __('common.search_expense_category_list') }}">
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search me-1"></i>
                            {{ __('common.search') }}
                        </button>
                        @if (request('search') || request('company_id'))
                            <a href="{{ route('category.index') }}" class="btn btn-secondary">
                                <i class="fa-solid fa-rotate-left me-1"></i> {{ __('common.reset') }}
                            </a>
                        @endif
                    </form>
                    @can('expense-category-list-create')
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
                                    <th>{{ __('common.company_name') }}</th>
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
                                        <td>{{ $category->company->name ?? '-' }}</td>
                                        <td>{{ $category->name ?? '-' }}</td>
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
                                            {{ date('d-m-Y', strtotime($category->created_at)) }}
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                    <i class="fa fa-ellipsis-v"></i>
                                                </button>
                                                <ul class="dropdown-menu dropdown-menu-end shadow">
                                                    <li class="mb-2">
                                                        @can('expense-category-list-edit')
                                                            <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                                data-bs-target="#editCategoryModal{{ $category->id }}">
                                                                <i class="fa fa-edit"></i> {{ __('common.edit') }}
                                                            </button>
                                                        @endcan
                                                    </li>
                                                    <li>
                                                        @can('expense-category-list-delete')
                                                            <form action="{{ route('category.destroy', $category->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="dropdown-item text-danger"
                                                                    onclick="return confirm('{{ __('common.delete_category_confirm') }}')">
                                                                    <i class="fa fa-trash"></i> {{ __('common.delete') }}
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">
                                            {{ __('common.no_category_found') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="p-3">
                        {{ $categories->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Add Modal --}}
    @include('BackEnd.Category.create')
    {{-- Edit Modal --}}
    @include('BackEnd.Category.edit')
@endsection

@push('scripts')
    @if ($errors->getBag('add')->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const modalElement = document.getElementById('addCategoryModal');

                if (modalElement) {
                    bootstrap.Modal.getOrCreateInstance(modalElement).show();
                }
            });
        </script>
    @endif

    @if ($errors->getBag('edit')->any() && session('edit_category_id'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const categoryId = @json(session('edit_category_id'));
                const modal = document.getElementById('editCategoryModal' + categoryId);

                if (modal) {
                    bootstrap.Modal.getOrCreateInstance(modal).show();
                }
            });
        </script>
    @endif
@endpush
