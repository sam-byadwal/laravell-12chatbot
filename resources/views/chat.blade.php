<!DOCTYPE html>
<html>
<head>
    <title>AI Chatbot</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .chat-container {
            width: 400px;
            height: 600px;
            background: #1e293b;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
        }

        .chat-header {
            padding: 15px;
            background: #0ea5e9;
            font-weight: bold;
            text-align: center;
        }

        .chat-box {
            flex: 1;
            padding: 15px;
            overflow-y: auto;
        }

        .message {
            margin: 10px 0;
            padding: 10px 15px;
            border-radius: 15px;
            max-width: 70%;
            animation: fadeIn 0.3s ease-in-out;
        }

        .user {
            background: #38bdf8;
            margin-left: auto;
        }

        .bot {
            background: #334155;
            margin-right: auto;
        }

        .typing {
            font-size: 12px;
            opacity: 0.7;
            margin: 5px;
        }

        .chat-input {
            display: flex;
            border-top: 1px solid #444;
        }

        .chat-input input {
            flex: 1;
            padding: 12px;
            border: none;
            outline: none;
            background: #020617;
            color: white;
        }

        .chat-input button {
            padding: 12px;
            background: #0ea5e9;
            border: none;
            color: white;
            cursor: pointer;
        }

        .chat-input button:hover {
            background: #0284c7;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>

</head>
<body>

<div class="chat-container">
    <div class="chat-header">🤖 AI Chatbot</div>

    <div class="chat-box" id="chatBox"></div>

    <div class="typing" id="typing" style="display:none;">AI is typing...</div>

    <div class="chat-input">
        <input type="text" id="message" placeholder="Type message..." onkeypress="handleEnter(event)">
        <button onclick="sendMessage()">Send</button>
    </div>
</div>

<script>
function addMessage(text, type) {
    let chatBox = document.getElementById('chatBox');

    let div = document.createElement('div');
    div.classList.add('message', type);
    div.innerText = text;

    chatBox.appendChild(div);
    chatBox.scrollTop = chatBox.scrollHeight;
}

function sendMessage() {
    let input = document.getElementById('message');
    let message = input.value;

    if (!message) return;

    addMessage(message, 'user');
    input.value = '';

    document.getElementById('typing').style.display = 'block';

    fetch('/chat', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ message: message })
    })
    .then(res => res.json())
    .then(data => {
        document.getElementById('typing').style.display = 'none';
        addMessage(data.reply || 'No response', 'bot');
    })
    .catch(() => {
        document.getElementById('typing').style.display = 'none';
        addMessage('Error connecting to AI', 'bot');
    });
}

function handleEnter(e) {
    if (e.key === 'Enter') {
        sendMessage();
    }
}
</script>

</body>
</html>