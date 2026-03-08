@extends('layouts.app')
@section('title','excluir usuário')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/deleteUser.css')}}">
@endpush
@section('content')
    <div class="delete-container">
        <div class="delete-card">

            <div class="warning-icon">⚠️</div>

            <div class="delete-header">
                <span class="form-eyebrow">Ação irreversível</span>
                <h1 class="delete-title">Excluir<br><em>Usuário</em></h1>
                <p class="delete-subtitle">Tem certeza que deseja excluir este usuário? Esta ação não pode ser desfeita.</p>
            </div>

            <div class="user-preview">
                <div class="user-avatar">{{ mb_substr($userName, 0, 1) }}</div>
                <div class="user-info">
                    <span class="user-name">{{ $userName }}</span>
                    <span class="user-email">{{ $userEmail }}</span>
                </div>
            </div>

            <form action="{{ route('deleteUserConfirm', $idUser) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="form-actions">
                    <button class="btn-delete" type="submit">
                        Sim, excluir usuário
                    </button>
                </div>
            </form>

            <a href="javascript:history.back()" class="btn-cancel">Cancelar</a>

            <p class="disclaimer">Ao confirmar, todos os dados deste usuário serão permanentemente removidos.</p>

        </div>
    </div>
@endsection

