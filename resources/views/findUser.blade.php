@extends('layouts.app')
@section('title','Encontrar usuário')
@push('styles')
    <link rel="stylesheet" href="{{  asset('css/findUser.css')   }}">

@endpush
@section('content')
    <div class="user-view-container">

        @if(empty($user))

            <div class="user-not-found">
                <div class="not-found-icon">🔍</div>
                <h1 class="not-found-title">Usuário não encontrado</h1>
                <p class="not-found-sub">O ID solicitado não corresponde a nenhum registro.</p>
                <a href="javascript:history.back()" class="btn-back-ghost">← Voltar</a>
            </div>

        @else

            <div class="user-view-card">

                <div class="user-banner"></div>

                <div class="user-avatar-wrap">
                    <div class="user-avatar">{{ mb_substr($user['nome'], 0, 1) }}</div>
                </div>

                <div class="user-body">

                    <div class="user-identity">
                        <span class="user-eyebrow">Detalhes do usuário</span>
                        <h1 class="user-name">{{ $user['nome'] }}</h1>
                    </div>

                    <div class="user-info-row">
                        <div class="info-item">
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $user['email'] }}</span>
                        </div>
                    </div>

                    <div class="card-divider"></div>

                    <div class="user-actions">
                        <a href="javascript:history.back()" class="btn-back">← Voltar</a>
                        <a href="{{ 'editUserForm/' . $user['id'] }}" class="btn-edit">✎ Editar</a>
                    </div>

                </div>
            </div>

        @endif

    </div>
@endsection

