@extends('BackEnd.Layouts.layout')

@section('title', __('common.party_management'))

@section('content')
    <div class="p-5">
        <div class="container-p-y">
            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
                <h4 class="mb-0">{{ __('party.customer_list') }}</h4>
                <div class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                    <form action="{{ route('party.index') }}" method="GET"
                        class="d-flex flex-wrap justify-content-center align-items-center gap-2">
                        <input type="search" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="{{ __('common.search_customer_list') }}">
                        <button type="submit" class="btn btn-primary">
                            <i class="fa fa-search me-1"></i>
                            {{ __('common.search') }}
                        </button>
                        @if (request('search'))
                            <a href="{{ route('party.index') }}" class="btn btn-secondary">
                                {{ __('common.reset') }}
                            </a>
                        @endif
                    </form>
                    @can('payee-list-create')
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPartyModal">
                            <i class="fa fa-plus me-2"></i>
                            {{ __('party.add_customer') }}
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
                                    <th>{{ __('party.customer_id') }}</th>
                                    <th>{{ __('party.company_name') }}</th>
                                    <th>{{ __('party.customer_name') }}</th>
                                    <th>{{ __('party.designation') }}</th>
                                    <th>{{ __('party.phone') }}</th>
                                    <th>{{ __('company.email') }}</th>
                                    <th>{{ __('party.address') }}</th>
                                    <th>{{ __('common.type') }}</th>
                                    <th>{{ __('party.status') }}</th>
                                    <th>{{ __('party.created_by') }}</th>
                                    <th width="150">{{ __('party.action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($parties as $party)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $party->party_id ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('party.profile', $party->id) }}">
                                                {{ $party->customerCompany->name ?? '-' }}
                                            </a>
                                        </td>
                                        <td>{{ $party->name ?? '-' }}</td>
                                        <td>{{ $party->designation ?? '-' }}</td>
                                        <td>{{ $party->phone ?? '-' }}</td>
                                        <td>{{ $party->email ?? '-' }}</td>
                                        <td>{{ $party->address ?? '-' }}</td>
                                        <td>
                                            @if ($party->type == 'Income')
                                                <span class="badge bg-success">{{ __('common.income') }}</span>
                                            @elseif($party->type == 'Expense')
                                                <span class="badge bg-danger">{{ __('common.expense') }}</span>
                                            @else
                                                <span class="badge bg-primary">{{ __('common.both') }}</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($party->status == 'Active')
                                                <span class="badge bg-success">{{ __('party.active') }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ __('party.inactive') }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $party->creator->name ?? '-' }}</td>
                                        <td>
                                            @can('payee-list-edit')
                                                <button class="btn btn-warning btn-sm editBtn" data-id="{{ $party->id }}"
                                                    data-name="{{ $party->name }}" data-phone="{{ $party->phone }}"
                                                    data-email="{{ $party->email }}" data-address="{{ $party->address }}"
                                                    data-status="{{ $party->status }}"
                                                    data-customer_company_id="{{ $party->customer_company_id }}"
                                                    data-designation="{{ $party->designation }}">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                            @endcan
                                            @can('payee-list-delete')
                                                <form action="{{ route('party.destroy', $party->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-danger btn-sm"
                                                        onclick="return confirm(@json(__('messages.delete_party_confirm')))">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="text-center">
                                            {{ __('party.no_customer_found') }}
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
    @include('BackEnd.Party.create')
    @include('BackEnd.Party.edit')
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.editBtn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                document.getElementById('edit_name').value = this.dataset.name;
                document.getElementById('edit_designation').value = this.dataset.designation;
                document.getElementById('edit_phone').value = this.dataset.phone;
                document.getElementById('edit_email').value = this.dataset.email;
                $('#edit_customer_company_id')
                    .val(this.dataset.customer_company_id || '')
                    .trigger('change');
                document.getElementById('edit_address').value = this.dataset.address;
                $('#edit_status').val(this.dataset.status).trigger('change');
                document.getElementById('editPartyForm').action =
                    "{{ url('/admin/party') }}/" + this.dataset.id;
                new bootstrap.Modal(
                    document.getElementById('editPartyModal')
                ).show();
            });
        });
    </script>

    @if ($errors->add->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('addPartyModal')).show();
            });
        </script>
    @endif

    @if ($errors->edit->any())
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                new bootstrap.Modal(document.getElementById('editPartyModal')).show();
            });
        </script>
    @endif
@endpush
