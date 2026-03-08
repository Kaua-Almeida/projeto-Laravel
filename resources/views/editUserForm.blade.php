@extends('layouts.app')
@section('title','editar usuário')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/editUserForm.css') }}">
@endpush
@section('content')
    <div class="form-container">
        <div class="form-card">

            <div class="form-header">
                <span class="form-eyebrow">Modificando registro</span>
                <h1 class="form-title">Editar<br><em>Usuário</em></h1>
                <span class="changed-badge" id="changedBadge">Alterações não salvas</span>
            </div>

            <form method="POST">
                @csrf
                @method('PUT')

                <div class="form-fields">
                    <div class="form-group">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" value="{{ $userName }}" data-original="{{ $userName }}">
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ $userEmail }}" data-original="{{ $userEmail }}">
                    </div>
                </div>

                <div class="form-actions" style="margin-top: 28px;">
                    <a href="javascript:history.back()" class="btn-cancel">Cancelar</a>
                    <button type="submit" class="btn-save">Salvar alterações</button>
                </div>
            </form>

        </div>
    </div>

    <script>
        const inputs = document.querySelectorAll('input[data-original]');
        const badge  = document.getElementById('changedBadge');

        function checkChanges() {
            const changed = [...inputs].some(i => i.value !== i.dataset.original);
            badge.classList.toggle('visible', changed);
            inputs.forEach(i => i.classList.toggle('modified', i.value !== i.dataset.original));
        }

        inputs.forEach(i => i.addEventListener('input', checkChanges));
    </script>
@endsection
