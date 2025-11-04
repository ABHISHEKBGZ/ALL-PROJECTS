// Elements
const chatBox = document.getElementById('chat-box');
const userInput = document.getElementById('user-input');
const sendButton = document.getElementById('send-button');

// Function to display messages
function displayMessage(text, sender = 'user') {
  const messageDiv = document.createElement('div');
  messageDiv.className = `message ${sender}`;
  messageDiv.textContent = text;
  chatBox.appendChild(messageDiv);
  chatBox.scrollTop = chatBox.scrollHeight; // Auto-scroll
}

// Display typing indicator
function showTypingIndicator() {
  const typingDiv = document.createElement('div');
  typingDiv.className = 'message bot typing-indicator';
  typingDiv.textContent = 'ChatGPT is typing...';
  typingDiv.id = 'typing-indicator';
  chatBox.appendChild(typingDiv);
  chatBox.scrollTop = chatBox.scrollHeight;
}

// Remove typing indicator
function removeTypingIndicator() {
  const typingDiv = document.getElementById('typing-indicator');
  if (typingDiv) typingDiv.remove();
}

// Fetch response from backend
async function fetchBotResponse(userMessage) {
  showTypingIndicator();

  try {
    const response = await fetch('/api/chat', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify({ message: userMessage }),
    });

    const data = await response.json();
    removeTypingIndicator();
    displayMessage(data.botMessage, 'bot');
  } catch (error) {
    console.error('Error fetching bot response:', error);
    removeTypingIndicator();
    displayMessage('Sorry, something went wrong. Please try again.', 'bot');
  }
}

// Handle message send
sendButton.addEventListener('click', () => {
  const userMessage = userInput.value.trim();
  if (!userMessage) return;

  displayMessage(userMessage, 'user');
  userInput.value = '';
  fetchBotResponse(userMessage);
});

// Send message on pressing Enter
userInput.addEventListener('keypress', (e) => {
  if (e.key === 'Enter') sendButton.click();
});