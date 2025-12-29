@extends('layouts.app')

@section('title', 'Chat with ' . ($thread->client_id === auth()->id() ? $thread->freelancer->name : $thread->client->name))

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow-sm" style="height: 80vh;">
                    <!-- Chat Header -->
                    <div class="card-header bg-white py-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center">
                                <a href="{{ route('inbox.index') }}" class="btn btn-sm btn-outline-secondary me-3">
                                    <i class="bi bi-arrow-left"></i>
                                </a>
                                <h5 class="mb-0">
                                    {{ auth()->id() === $thread->client_id ? $thread->freelancer->name : $thread->client->name }}
                                </h5>
                            </div>
                            <a href="{{ route('jobs.show', $thread->job) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-briefcase"></i> View Job
                            </a>
                        </div>
                    </div>

                    <!-- Messages Area -->
                    <div class="card-body overflow-auto bg-light" id="messages-container">
                        @forelse($thread->messages as $message)
                            @php
                                $isMe = $message->sender_id === auth()->id();
                            @endphp

                            <div class="d-flex mb-3 {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                                <div class="card {{ $isMe ? 'bg-primary text-white' : 'bg-white' }}"
                                    style="max-width: 75%; border-radius: 15px;">
                                    <div class="card-body py-2 px-3">
                                        @if($message->body)
                                            <p class="mb-1">{{ $message->body }}</p>
                                        @endif

                                        @if($message->attachments->count() > 0)
                                            <div class="mt-2">
                                                @foreach($message->attachments as $attachment)
                                                    <div class="mb-1">
                                                        <a href="{{ $attachment->url }}" target="_blank"
                                                            class="{{ $isMe ? 'text-white' : 'text-primary' }} text-decoration-none">
                                                            <i class="bi bi-paperclip"></i> {{ $attachment->original_name }}
                                                        </a>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="text-end" style="font-size: 0.7rem; opacity: 0.8;">
                                            {{ $message->created_at->format('H:i') }}
                                            @if($isMe)
                                                <i class="bi bi-check{{ $message->read ? '-all' : '' }}"></i>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-5">
                                <small>Start the conversation about <strong>{{ $thread->job->title }}</strong></small>
                            </div>
                        @endforelse
                    </div>

                    <!-- Input Area -->
                    <div class="card-footer bg-white py-3">
                        <form action="{{ route('inbox.store', $thread) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="input-group">
                                <button class="btn btn-outline-secondary" type="button"
                                    onclick="document.getElementById('attachments').click()">
                                    <i class="bi bi-paperclip"></i>
                                </button>
                                <input type="file" id="attachments" name="attachments[]" multiple class="d-none"
                                    onchange="updateFileCount()">

                                <input type="text" name="body" class="form-control" placeholder="Type a message..."
                                    autocomplete="off">

                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-send"></i>
                                </button>
                            </div>
                            <small id="file-count" class="text-muted ms-2 mt-1 d-block"></small>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Scroll to bottom of chat
        const container = document.getElementById('messages-container');
        container.scrollTop = container.scrollHeight;

        function updateFileCount() {
            const input = document.getElementById('attachments');
            const count = document.getElementById('file-count');
            if (input.files.length > 0) {
                count.textContent = input.files.length + ' file(s) selected';
            } else {
                count.textContent = '';
            }
        }
    </script>
@endsection