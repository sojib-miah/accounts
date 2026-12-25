@extends('BackEnd.Layouts.layout')

@section('title', __('common.contact_list'))

@section('content')
    <div class="mt-5">
        <div class="p-5">
            {{-- Page Header --}}
            <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-1"><i class="fa-solid fa-list-ul me-2"></i> {{ __('common.contact_requests_list') }}</h4>
                    <p class="text-muted mb-0">
                        {{ __('common.manage_contact_demo_requests') }}
                    </p>
                </div>
                <div>
                    <span class="badge bg-primary fs-6">
                        {{ $contacts->count() }} {{ __('common.contacts') }}
                    </span>
                </div>
            </div>

            {{-- Contact Table Card --}}
            <div class="card border-0 shadow-sm">
                <div class="card-header py-3">
                    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
                        <h5 class="mb-0">
                            {{ __('common.contact_requests') }}
                        </h5>
                        <span class="text-muted small">
                            {{ __('common.latest_requests_first') }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    @if ($contacts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>{{ __('common.sn') }}</th>
                                        <th>{{ __('common.name') }}</th>
                                        <th>{{ __('common.email') }}</th>
                                        <th>{{ __('common.phone') }}</th>
                                        <th>{{ __('common.submitted') }}</th>
                                        <th class="text-center">{{ __('common.action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($contacts as $contact)
                                        <tr>
                                            {{-- ID --}}
                                            <td>
                                                <span class="text-muted">
                                                    {{ $contact->id }}
                                                </span>
                                            </td>
                                            {{-- Name --}}
                                            <td>
                                                <div class="d-flex flex-wrap gap-2 align-items-center">
                                                    {{-- Avatar --}}
                                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                                                        style="width: 42px; height: 42px;">
                                                        {{ strtoupper(substr($contact->name, 0, 1)) }}
                                                    </div>
                                                    <div>
                                                        <div class="fw-semibold">
                                                            {{ $contact->name }}
                                                        </div>
                                                        <small class="text-muted">
                                                            {{ __('common.contact_request') }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>
                                            {{-- Email --}}
                                            <td>
                                                <a href="mailto:{{ $contact->email }}" class="text-decoration-none">
                                                    {{ $contact->email }}
                                                </a>
                                            </td>
                                            {{-- Phone --}}
                                            <td>
                                                @if ($contact->phone)
                                                    <a href="tel:{{ $contact->phone }}" class="text-decoration-none">
                                                        {{ $contact->phone }}
                                                    </a>
                                                @else
                                                    <span class="text-muted">
                                                        {{ __('common.not_available') }}
                                                    </span>
                                                @endif
                                            </td>
                                            {{-- Date --}}
                                            <td>
                                                <div>
                                                    {{ $contact->created_at->format('d M Y') }}
                                                </div>
                                                <small class="text-muted">
                                                    {{ $contact->created_at->format('h:i A') }}
                                                </small>
                                            </td>
                                            <td class="text-center">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light border-0" data-bs-toggle="dropdown">
                                                        <i class="fa fa-ellipsis-v"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-end shadow">
                                                        <li>
                                                            <button type="button" class="dropdown-item"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#contactModal{{ $contact->id }}">
                                                                <i class="fa fa-eye me-1"></i>
                                                                {{ __('common.view_details') }}
                                                            </button>
                                                        </li>
                                                        <li>
                                                            <button type="button" class="dropdown-item text-danger"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#deleteModal{{ $contact->id }}">
                                                                <i class="fa fa-trash me-1"></i>
                                                                {{ __('common.delete_contact') }}
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>

                                        {{-- CONTACT DETAILS MODAL --}}
                                        <div class="modal fade" id="contactModal{{ $contact->id }}" tabindex="-1"
                                            aria-labelledby="contactModalLabel{{ $contact->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                                <div class="modal-content">
                                                    {{-- Modal Header --}}
                                                    <div class="modal-header">
                                                        <div>
                                                            <h5 class="modal-title"
                                                                id="contactModalLabel{{ $contact->id }}">
                                                                {{ __('common.contact_details') }}
                                                            </h5>
                                                            <small class="text-muted">
                                                                Request #{{ $contact->id }}
                                                            </small>
                                                        </div>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="{{ __('common.close') }}"></button>
                                                    </div>
                                                    {{-- Modal Body --}}
                                                    <div class="modal-body">
                                                        {{-- Contact Header --}}
                                                        <div class="text-center mb-4">
                                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                                                style="width: 70px; height: 70px; font-size: 28px;">
                                                                {{ strtoupper(substr($contact->name, 0, 1)) }}
                                                            </div>
                                                            <h4 class="mb-1">
                                                                {{ $contact->name }}
                                                            </h4>
                                                            <p class="text-muted mb-0">
                                                                {{ __('common.contact_request') }}
                                                            </p>
                                                        </div>
                                                        {{-- Details --}}
                                                        <div class="row g-3">
                                                            {{-- Name --}}
                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100">
                                                                    <small class="text-muted d-block mb-1">
                                                                        {{ __('common.name') }}
                                                                    </small>
                                                                    <div class="fw-semibold">
                                                                        {{ $contact->name }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{-- Email --}}
                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100">
                                                                    <small class="text-muted d-block mb-1">
                                                                        {{ __('common.email') }}
                                                                    </small>
                                                                    <a href="mailto:{{ $contact->email }}"
                                                                        class="fw-semibold text-decoration-none">
                                                                        {{ $contact->email }}
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            {{-- Phone --}}
                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100">
                                                                    <small class="text-muted d-block mb-1">
                                                                        {{ __('common.phone') }}
                                                                    </small>
                                                                    @if ($contact->phone)
                                                                        <a href="tel:{{ $contact->phone }}"
                                                                            class="fw-semibold text-decoration-none">
                                                                            {{ $contact->phone }}
                                                                        </a>
                                                                    @else
                                                                        <span class="text-muted">
                                                                            {{ __('common.not_provided') }}
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            {{-- Submitted Date --}}
                                                            <div class="col-md-6">
                                                                <div class="border rounded p-3 h-100">
                                                                    <small class="text-muted d-block mb-1">
                                                                        {{ __('common.submitted_at') }}
                                                                    </small>
                                                                    <div class="fw-semibold">
                                                                        {{ $contact->created_at->format('d M Y, h:i A') }}
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            {{-- Message --}}
                                                            <div class="col-12">
                                                                <div class="border rounded p-3">
                                                                    <small class="text-muted d-block mb-2">
                                                                        {{ __('common.message') }}
                                                                    </small>
                                                                    @if ($contact->message)
                                                                        <div class="bg-light rounded p-3"
                                                                            style="white-space: pre-line;">
                                                                            {{ $contact->message }}
                                                                        </div>
                                                                    @else
                                                                        <span class="text-muted">
                                                                            {{ __('common.no_message_provided') }}
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- Modal Footer --}}
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                            <i class="fa-solid fa-xmark me-1"></i> {{ __('common.close') }}
                                                        </button>
                                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                                                            data-bs-target="#deleteModal{{ $contact->id }}"
                                                            data-bs-dismiss="modal">
                                                            <i class="fa fa-trash me-1"></i>
                                                            {{ __('common.delete_contact') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- DELETE CONFIRMATION MODAL --}}
                                        <div class="modal fade" id="deleteModal{{ $contact->id }}" tabindex="-1"
                                            aria-labelledby="deleteModalLabel{{ $contact->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="deleteModalLabel{{ $contact->id }}">
                                                            {{ __('common.delete_contact') }}
                                                        </h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                            aria-label="{{ __('common.close') }}"></button>
                                                    </div>
                                                    <div class="modal-body text-center py-4">
                                                        <div class="bg-danger-subtle text-danger rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                                            style="width: 60px; height: 60px;">
                                                            <i class="fa fa-trash fs-4"></i>
                                                        </div>
                                                        <h5>
                                                            {{ __('common.are_you_sure') }}
                                                        </h5>
                                                        <p class="text-muted mb-0">
                                                            {{ __('common.are_you_about_delete_contact') }}
                                                            <strong>
                                                                {{ $contact->name }}
                                                            </strong>
                                                            {{ __('common.from_your_contacts') }}
                                                        </p>
                                                        <p class="text-danger small mt-2 mb-0">
                                                            {{ __('common.action_cannot_be_undone') }}
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary"
                                                            data-bs-dismiss="modal">
                                                            <i class="fa-solid fa-xmark me-1"></i>
                                                            {{ __('common.cancel') }}
                                                        </button>
                                                        {{-- Delete Form --}}
                                                        <form action="{{ route('contact.destroy', $contact->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger">
                                                                <i class="fa fa-trash me-1"></i>
                                                                {{ __('common.yes_delete_label') }}
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="p-3">
                                {{ $contacts->links() }}
                            </div>
                        </div>
                    @else
                        {{-- Empty State --}}
                        <div class="text-center py-5">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3"
                                style="width: 70px; height: 70px;">
                                <i class="fa-solid fa-envelope-open-text fs-2"></i>
                            </div>
                            <h5 class="mb-2">
                                {{ __('common.no_contact_requests') }}
                            </h5>
                            <p class="text-muted mb-0">
                                {{ __('common.contact_requests_empty_state') }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
