<x-layout-site>
    <x-slot:title>Chatbot</x-slot:title>

    <section class="main min-h-screen bg-gradient-to-br from-gray-900 via-purple-900 to-black py-10">
        <div class="  max-w-4xl mx-auto p-6 bg-black/60 backdrop-blur-md shadow-xl rounded-lg border border-purple-500/30">
            <h2 class="text-3xl font-extrabold text-center text-purple-300 mb-6 tracking-wide">🔮 Trò chuyện cùng Chatbot</h2>

            <div id="chatLog"
                class="border border-purple-500/20 p-4 h-96 overflow-y-auto bg-gray-800/60 rounded-lg text-white space-y-3">
                <!-- Tin nhắn -->
            </div>

            <div class="flex gap-2 mt-4">
                <input type="text" id="chatInput"
                    class="flex-1 bg-gray-900 border border-purple-500/40 px-4 py-2 rounded-lg focus:ring-2 focus:ring-purple-500 focus:outline-none text-white placeholder-gray-400"
                    placeholder="👻 Gửi lời thì thầm...">
                <button onclick="sendMessage()"
                    class="bg-purple-700 hover:bg-purple-800 text-white px-5 py-2 rounded-lg shadow-lg font-semibold transition-all duration-200">
                    Gửi
                </button>
            </div>
        </div>
    </section>

    <style>
        .chat-row {
            display: flex;
        }

        .chat-row.right {
            justify-content: flex-end;
        }

        .chat-row.left {
            justify-content: flex-start;
        }

        .chat-msg {
            max-width: 70%;
            padding: 0.75rem 1rem;
            border-radius: 1rem;
            line-height: 1.6;
            word-wrap: break-word;
            box-shadow: 0 0 8px rgba(139, 92, 246, 0.3);
        }

        .chat-right {
            background: linear-gradient(145deg, #7c3aed, #4c1d95);
            color: white;
            border-bottom-right-radius: 0;
        }

        .chat-left {
            background: rgba(255, 255, 255, 0.1);
            color: #e5e7eb;
            border-bottom-left-radius: 0;
        }
    </style>

    <script>
        function sendMessage() {
            const input = document.getElementById('chatInput');
            const message = input.value.trim();
            if (!message) return;

            const chatLog = document.getElementById('chatLog');

            chatLog.innerHTML += `
                <div class="chat-row right">
                    <div class="chat-msg chat-right">
                        ${message}
                    </div>
                </div>`;
            input.value = "";

            fetch("{{ route('site.chat') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        message
                    })
                })
                .then(res => res.json())
                .then(data => {
                    chatLog.innerHTML += `
                        <div class="chat-row left">
                            <div class="chat-msg chat-left">
                                ${data.reply}
                            </div>
                        </div>`;
                    chatLog.scrollTop = chatLog.scrollHeight;
                })
                .catch(() => {
                    chatLog.innerHTML += `<div class="text-red-400 mt-2">⚠️ Có lỗi rồi bố ơi...</div>`;
                });
        }

        document.getElementById('chatInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendMessage();
            }
        });
    </script>
</x-layout-site>





<script>
    function sendMessage() {
        const input = document.getElementById('chatInput');
        const message = input.value.trim();
        if (!message) return;

        const chatLog = document.getElementById('chatLog');

        chatLog.innerHTML += `
            <div class="chat-row right">
                <div class="chat-msg chat-right">
                    ${message}
                </div>
            </div>`;
        input.value = "";

        fetch("{{ route('site.chat') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    message
                })
            })
            .then(res => res.json())
            .then(data => {
                chatLog.innerHTML += `
                    <div class="chat-row left">
                        <div class="chat-msg chat-left">
                            ${data.reply}
                        </div>
                    </div>`;
                chatLog.scrollTop = chatLog.scrollHeight;
            })
            .catch(() => {
                chatLog.innerHTML += `<div class="text-red-500">Gặp sự cố rồi bố ơi!</div>`;
            });
    }

    // ⌨️ Bắt sự kiện enter
    document.getElementById('chatInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
</script>
