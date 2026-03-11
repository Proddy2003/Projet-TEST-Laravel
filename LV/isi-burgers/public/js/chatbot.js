// js/chatbot.js
document.addEventListener('DOMContentLoaded', function() {
    let button = document.getElementById("chatbot-button");
    let windowChat = document.getElementById("chatbot-window");

    if (button && windowChat) {
        button.onclick = function() {
            // On vérifie le style calculé pour être sûr
            if (windowChat.style.display === "none" || windowChat.style.display === "") {
                windowChat.style.display = "flex";
            } else {
                windowChat.style.display = "none";
            }
        };
    }
});
