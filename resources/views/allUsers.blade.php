@extends('layouts.app')
@section('title','Usuários')
@push('styles')
    <link rel="stylesheet" href="{{asset('css/allUsers.css')}}">
@endpush
@section('content')
    @if(session('sucessEdit'))
        <div class="toast toast-success">
            <span class="toast-icon">✓</span>
            {{ session('sucessEdit') }}
        </div>
    @endif
    @if(session('sucessDelete'))
        <div class="toast toast-delete">
            <span class="toast-icon">✕</span>
            {{ session('sucessDelete') }}
        </div>
    @endif

    <div class="page-header">
        <h1 class="page-title">Todos os<br><em>Usuários</em></h1>
        @if(!empty($allUsers))
            <span class="user-count">{{ count($allUsers) }} registros</span>
        @endif
    </div>

    <div class="users-container">

        @if(empty($allUsers))
            <p class="no-users">Nenhum usuário encontrado.</p>
        @else
            @foreach($allUsers as $users)
                <div class="user-card">

                    <div class="user-avatar">
                        {{ mb_substr($users['nome'], 0, 1) }}
                    </div>

                    <a class="user-link" href="{{ route('findUser', $users['id']) }}">
                        <div class="user-field">
                            <span class="user-field-label">Nome</span>
                            <span class="user-field-value">{{ $users['nome'] }}</span>
                        </div>
                        <div class="user-field">
                            <span class="user-field-label">Email</span>
                            <span class="user-field-value email">{{ $users['email'] }}</span>
                        </div>
                    </a>

                    <div class="card-divider"></div>

                    <div class="user-actions">
                        <button class="btn-edit">
                            <a href="{{ 'editUserForm/' . $users['id'] }}">Editar</a>
                        </button>
                        <button class="btn-delete">
                            <a href="{{ 'deleteUser/' . $users['id'] }}">Excluir</a>
                        </button>
                    </div>

                </div>
            @endforeach
        @endif

    </div>
@endsection

