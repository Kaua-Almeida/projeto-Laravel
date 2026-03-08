@extends('layouts.app')
@section('title', 'Home')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
@endpush

@section('content')

    <div class="container">
        <form method="POST" class="form-card">
            @csrf

            <div class="form-header">
                <span class="form-eyebrow">Novo registro</span>
                <h2 class="form-title">Cadastro de<br><em>Usuário</em></h2>
            </div>

            <div class="form-fields">
                <div class="form-group">
                    <label for="nome">Nome do usuário</label>
                    <input type="text" id="nome" name="nome" placeholder="Ex: kaka" value="{{ old('nome') }}">
                </div>

                <div class="form-group">
                    <label for="email">Email do usuário</label>
                    <input type="email" id="email" name="email" placeholder="Ex: kaka@gmail.com" value="{{ old('email') }}">
                </div>
            </div>

            <button type="submit">Cadastrar</button>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!empty(session('sucess')))
                <p class="success-msg">{{ session('sucess') }}</p>
            @endif



        </form>
    </div>

@endsection
