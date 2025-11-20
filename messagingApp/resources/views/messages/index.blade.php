@extends('layouts.app')

@section('content')
<div class="container col-md-8 mt-5">
    <h3 class="mb-4 text-center">Messages</h3>

    @if($users->count() == 0)
        <div class="alert alert-info text-center">
            No users available for messaging.
        </div>
    @else
        <div class="list-group">
            @foreach($users as $user)
                @php
                    // Get last message between logged-in user and this user
                    $last = App\Models\Message::where(function($q) use ($user) {
                        $q->where('sender_id', Auth::id())->where('receiver_id', $user->id);
                    })->orWhere(function($q) use ($user) {
                        $q->where('sender_id', $user->id)->where('receiver_id', Auth::id());
                    })->latest()->first();

                    // Count unread messages
                    $unread = App\Models\Message::where('sender_id', $user->id)
                             ->where('receiver_id', Auth::id())
                             ->where('seen', false)->count();
                @endphp

                <a href="{{ route('messages.chat', $user->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center shadow-sm mb-2 rounded">
                    <div>
                        <strong>{{ $user->name }}</strong><br>
                        @if($last)
                            <small class="text-muted">{{ Str::limit($last->message, 50) }}</small>
                        @else
                            <small class="text-muted">No messages yet</small>
                        @endif
                    </div>

                    <div class="text-end">
                        @if($last)
                            <small class="text-muted">{{ $last->created_at->diffForHumans() }}</small>
                        @endif
                        @if($unread > 0)
                            <span class="badge bg-danger rounded-pill">{{ $unread }}</span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</div>
@endsection
