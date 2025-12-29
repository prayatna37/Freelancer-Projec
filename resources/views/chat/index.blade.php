@extends('layouts.app')

@section('title', 'Inbox')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <h2 class="mb-4"><i class="bi bi-chat-dots"></i> Inbox</h2>

                @if($threads->count() > 0)
                    <div class="list-group">
                        @foreach($threads as $thread)
                            @php
                                $isClient = auth()->id() === $thread->client_id;
                                $otherUser = $isClient ? $thread->freelancer : $thread->client;
                                $lastMessage = $thread->messages->first();
                                $hasUnread = $lastMessage && !$lastMessage->read && $lastMessage->sender_id !== auth()->id();
                            @endphp

                            <a href="{{ route('inbox.show', $thread) }}"
                                class="list-group-item list-group-item-action d-flex align-items-start {{ $hasUnread ? 'bg-light fw-bold' : '' }}">

                                <div class="me-3 position-relative">
                                    <!-- Initials Avatar -->
                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center"
                                        style="width: 50px; height: 50px; font-size: 1.2rem;">
                                        {{ substr($otherUser->name, 0, 1) }}
                                    </div>
                                    @if($hasUnread)
                                        <span
                                            class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle">
                                            <span class="visually-hidden">New alerts</span>
                                        </span>
                                    @endif
                                </div>

                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h5 class="mb-0">{{ $otherUser->name }}</h5>
                                        <small class="text-muted">{{ $thread->updated_at->diffForHumans() }}</small>
                                    </div>

                                    <p class="mb-1 text-muted small">
                                        <i class="bi bi-briefcase"></i> {{ $thread->job->title }}
                                    </p>

                                    <p class="mb-0 text-truncate" style="max-width: 500px;">
                                        @if($lastMessage)
                                            @if($lastMessage->sender_id === auth()->id())
                                                <span class="text-muted">You:</span>
                                            @endif
                                            {{ $lastMessage->body ?: 'Sent an attachment' }}
                                        @else
                                            <em class="text-muted">No messages yet</em>
                                        @endif
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="alert alert-info text-center py-5">
                        <i class="bi bi-chat-square-text display-4 mb-3 d-block"></i>
                        <h4>No messages yet</h4>
                        <p class="mb-0">Connect with clients or freelancers to start a conversation.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection