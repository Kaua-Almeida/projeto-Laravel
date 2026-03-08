@extends('layouts.app')
@section('title','perfil')
@push('styles')
    <link rel="stylesheet" href="{{asset('css/profile.css')}}">
@endpush
@section('content')
    <div class="profile-container">
        <div class="profile-card">

            <div class="profile-banner"></div>

            <div class="profile-avatar-wrap">
                <div class="profile-avatar">
                    {{ mb_substr($profileUserName, 0, 1) }}
                </div>
            </div>

            <div class="profile-body">

                <div class="profile-identity">
                    <span class="profile-eyebrow">Perfil do usuário</span>
                    <h1 class="profile-name">{{ $profileUserName }}</h1>
                </div>

                @if(!empty($profileUserApresentation))
                    <div>
                        <p class="profile-bio-label">Apresentação</p>
                        <p class="profile-bio">{{ $profileUserApresentation }}</p>
                    </div>

                    <div class="profile-divider"></div>
                @endif



            </div>
        </div>
    </div>
@endsection
