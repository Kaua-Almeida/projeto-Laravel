@extends('layouts.app')
@section('title','Posts')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/showPostsAllUsers.css') }}">
@endpush
@section('content')
    <div class="page-header">
        <p class="page-eyebrow">Feed geral</p>
        <h1 class="page-title">Posts de<br><em>Usuários</em></h1>
    </div>

    <div class="posts-container">

        @forelse($userPosts as $userPost)

            <div class="user-post-card">

                <div class="card-header">
                    <div class="author-avatar">{{ mb_substr($userPost['nome'], 0, 1) }}</div>
                    <div class="author-info">
                        <span class="author-label">Autor</span>
                        <span class="author-name">{{ $userPost['nome'] }}</span>
                    </div>
                    <span class="post-count-badge">
                    {{ count($userPost['post']) }}
                        {{ count($userPost['post']) === 1 ? 'post' : 'posts' }}
                </span>
                </div>

                @if(count($userPost['post']) > 0)
                    <div class="posts-list">
                        @foreach($userPost['post'] as $index => $post)
                            <div class="post-item">
                                <span class="post-index">{{ $index + 1 }}</span>
                                <span class="post-dot"></span>
                                <p class="post-title">{{ $post['title'] }}</p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="no-posts">Nenhum post publicado ainda.</p>
                @endif

            </div>

        @empty
            <div class="empty-state">
                <span class="empty-icon">📭</span>
                <p class="empty-title">Nenhum post encontrado</p>
            </div>
        @endforelse

    </div>

@endsection
