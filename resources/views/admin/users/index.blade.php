@extends('layouts.admin')

@section('title', trans('pages.admin.users.index.title'))

@section('content')

    <div class="container-fluid py-3">

        <div class="aurora-card background-surface-2 p-4 mb-4">

            <div class="display-flex justify-between align-center">

                <h1 class="h2">
                    {{ trans('pages.admin.users.index.title') }}
                </h1>

            </div>

            <div class="container mt-5">

                <form class="row align-center" 
                      action="{{ localizedRoute('admin.users.index') }}" 
                      method="GET">

                    <div class="col">

                        <div class="aurora-search">

                            <label class="visually-hidden" 
                                   for="search">
                                {{ trans('buttons.search') }}
                            </label>

                            <input class="form-control search-input" 
                                   id="search" 
                                   name="search" 
                                   type="text"
                                   value="{{ request('search') }}" 
                                   autocomplete="off"
                                   placeholder="{{ trans('buttons.search') }}">

                            <button class="search-button" 
                                    type="submit"
                                    title="{{ trans('buttons.search') }}">

                                <span class="bi bi-search" 
                                      aria-hidden="true"> </span>

                            </button>

                        </div>

                    </div>

                    <div class="col">

                        <label class="visually-hidden" 
                               for="role">
                            {{ trans('pages.admin.users.index.filter-role') }}
                        </label>

                        <select class="form-select" 
                                id="role" 
                                name="role">

                            <option value="">
                                {{ trans('pages.admin.users.index.all-users') }}
                            </option>

                            <option value="Admin" @if(request('role') == 'Admin') selected @endif>
                                {{ trans('pages.admin.users.index.admin') }}
                            </option>

                            <option value="Student" @if(request('role') == 'Student') selected @endif>
                                {{ trans('pages.admin.users.index.student') }}
                            </option>

                        </select>

                    </div>

                    <div class="display-flex justify-center mt-3">

                        @if(request('search') || 
                                request('role'))
                            <a class="aurora-button outline-button small-button light-button" 
                               href="{{ localizedRoute('admin.users.index') }}">
                                {{ trans('buttons.clear') }}
                            </a>
                        @endif

                    </div>

                </form>

            </div>

        </div>

        @include('aurora.components.alerts')

        <div class="aurora-card">

            <div class="table-container p-1">

                <table class="aurora-table striped hover">

                    <thead>
                        <tr>
                            <th scope="col">
                                {{ trans('pages.admin.users.index.picture') }}
                            </th>

                            <th scope="col">
                                {{ trans('pages.admin.users.index.name') }}
                            </th>

                            <th scope="col">
                                {{ trans('pages.admin.users.index.username') }}
                            </th>

                            <th scope="col">
                                {{ trans('pages.admin.users.index.email') }}
                            </th>

                            <th class="text-center" 
                                scope="col">
                                {{ trans('pages.admin.users.index.role') }}
                            </th>

                            <th class="text-center" 
                                scope="col">
                                {{ trans('pages.admin.users.index.registration-date') }}
                            </th>

                            <th class="text-center" 
                                scope="col">
                                {{ trans('pages.admin.users.index.actions') }}
                            </th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($users as $user)

                            <tr class="{{ $user->isBanned() ? 'banned-user' : '' }}">
                                <td>
                                    <img class="admin-thumbnail me-3" 
                                         src="{{ $user->profile_picture_url }}" 
                                         alt="{{ $user->name }}"
                                         loading="lazy">
                                </td>

                                <td>
                                    {{ $user->name }}
                                </td>

                                <td>
                                    {{ $user->username }}
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>

                                <td class="text-center">
                                    <span class="aurora-badge {{ $user->isAdmin() ? 'badge-warning' : 'badge-primary' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    {{ $user->created_at->format('d/m/Y') }}
                                </td>

                                <td class="actions-cell text-center">

                                    @can('manage-user', $user)

                                        @if($user->role !== 'Admin')

                                            <form class="display-inline" 
                                                  action="{{ localizedRoute('admin.users.updateRole', $user) }}" 
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <input name="role" 
                                                       type="hidden" 
                                                       value="Admin">

                                                <button class="aurora-button small-button warning-button" 
                                                        type="submit">

                                                    <span class="bi bi-arrow-up-circle" 
                                                          aria-hidden="true"> </span>

                                                </button>

                                            </form>

                                        @else

                                            <form class="display-inline" 
                                                  action="{{ localizedRoute('admin.users.updateRole', $user) }}" 
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <input name="role" 
                                                       type="hidden" 
                                                       value="Student">

                                                <button class="aurora-button small-button primary-button" 
                                                        type="submit">

                                                    <span class="bi bi-arrow-down-circle" 
                                                          aria-hidden="true"> </span>

                                                </button>

                                            </form>

                                        @endif

                                        <form class="display-inline" 
                                              action="{{ localizedRoute('admin.users.toggleBan', $user) }}" 
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <button class="aurora-button small-button {{ $user->isBanned() ? 'success-button' : 'danger-button' }}" 
                                                    type="submit">

                                                <span class="bi {{ $user->isBanned() ? 'bi-unlock-fill' : 'bi-lock-fill' }}" 
                                                      aria-hidden="true"> </span>

                                            </button>

                                        </form>

                                    @else
                                        
                                        @if ($user->isSuperAdmin())
                                            <span class="aurora-badge badge-info">
                                                Aurora
                                            </span>
                                        @elseif (auth()->user()->id === $user->id)
                                            <span class="aurora-badge badge-light">
                                                {{ trans('pages.admin.users.index.you') }}
                                            </span>
                                        @else
                                            <span class="aurora-badge badge-tertiary">
                                                {{ trans('pages.admin.users.index.no-permission') }}
                                            </span>
                                        @endif

                                    @endcan

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td class="text-center py-4" 
                                    colspan="7">
                                    {{ trans('pages.admin.users.index.no-users-found') }}
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            @if($users->hasPages())
                <div class="pagination-section">
                    <nav aria-label="{{ trans('pagination.label') }}">
                        <small>
                            {{ $users->links() }}
                        </small>
                    </nav>
                </div>
            @endif

        </div>

    </div>

@endsection