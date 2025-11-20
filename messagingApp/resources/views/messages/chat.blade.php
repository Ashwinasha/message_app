@extends('layouts.app')

@section('content')

<style>
    .chat-container { max-width: 700px; margin: auto; }
    .chat-header { background: #0d6efd; color: #fff; padding: 12px 20px; font-size: 18px; border-radius: 8px 8px 0 0; font-weight: bold; }
    #chat-box { height: 400px; overflow-y: auto; padding: 15px; background: #f2f2f2; border: 1px solid #ddd; border-top: none; }
    .chat-bubble { padding: 10px 14px; border-radius: 16px; max-width: 70%; margin-bottom: 12px; font-size: 15px; line-height: 1.4; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
    .me { background: #d1e7dd; margin-left: auto; text-align: left; }
    .other { background: #ffffff; margin-right: auto; text-align: left; }
    .timestamp { display: block; margin-top: 6px; font-size: 12px; color: #666; }
    .send-box { background: #fff; padding: 15px; border: 1px solid #ddd; border-top: none; border-radius: 0 0 8px 8px; }
</style>

<div class="chat-container">
    <div class="chat-header">Chat with {{ $user->name }}</div>

    <div id="chat-box">
        <!-- Messages load here -->
    </div>

    <form id="sendForm" class="send-box">
        @csrf
        <input type="hidden" name="receiver_id" value="{{ $user->id }}">
        <textarea name="message" class="form-control mb-2" placeholder="Type a message..." required></textarea>
        <button class="btn btn-primary w-100">Send</button>
    </form>
</div>

<script>
async function fetchMessages() {
    try {
        let res = await fetch("{{ route('messages.fetch', ['user' => $user->id]) }}");
        let data = await res.json();

        let chatBox = document.querySelector("#chat-box");
        let html = "";

        data.forEach(msg => {
            let isMe = msg.sender_id == {{ Auth::id() }};
            html += `
                <div class="chat-bubble ${isMe ? 'me' : 'other'}">
                    <strong>${isMe ? 'Me' : '{{ $user->name }}'}</strong><br>
                    ${msg.message}
                    <span class="timestamp">${new Date(msg.created_at).toLocaleString()}</span>
                </div>
            `;
        });

        chatBox.innerHTML = html;
        chatBox.scrollTop = chatBox.scrollHeight;

    } catch(e) {
        console.error(e);
    }
}

// Auto refresh every 2s
setInterval(fetchMessages, 2000);
fetchMessages();

document.querySelector("#sendForm").onsubmit = async e => {
    e.preventDefault();
    let form = new FormData(e.target);

    await fetch("{{ route('messages.send') }}", {
        method: "POST",
        body: form
    });

    e.target.reset();
    fetchMessages();
};
</script>

@endsection
