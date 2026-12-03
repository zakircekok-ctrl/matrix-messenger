document.addEventListener("DOMContentLoaded", () => {
    const chatBox = document.getElementById("chat-box");
    const chatForm = document.getElementById("chat-form");
    const messageInput = document.getElementById("message");

    if (!chatBox) return;

    async function loadMessages() {
        try {
            const response = await fetch("chat.php", {
                headers: { "X-Requested-With": "XMLHttpRequest" }
            });

            if (!response.ok) return;

            const data = await response.json();

            chatBox.replaceChildren();

            data.forEach((item) => {
                const message = document.createElement("div");
                message.className = "message";

                const username = document.createElement("strong");
                username.textContent = item.username || "User";

                const content = document.createElement("p");
                content.textContent = item.message || "";

                message.append(username, content);
                chatBox.appendChild(message);
            });

            chatBox.scrollTop = chatBox.scrollHeight;
        } catch (error) {
            console.error("Gagal memuat pesan:", error);
        }
    }

    if (chatForm && messageInput) {
        chatForm.addEventListener("submit", async (event) => {
            event.preventDefault();

            const message = messageInput.value.trim();
            if (!message) return;

            const formData = new FormData();
            formData.append("message", message);

            try {
                const response = await fetch("chat.php", {
                    method: "POST",
                    body: formData
                });

                if (response.ok) {
                    messageInput.value = "";
                    loadMessages();
                }
            } catch (error) {
                console.error("Gagal mengirim pesan:", error);
            }
        });
    }

    loadMessages();
    setInterval(loadMessages, 3000);
});
