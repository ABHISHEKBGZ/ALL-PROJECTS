// Toggle password visibility
function togglePassword(inputId) {
    const input = document.getElementById(inputId);
    input.type = input.type === "password" ? "text" : "password";
}

// Simulate OTP Sending
function sendOTP() {
    alert("OTP sent to your contact!");
    document.getElementById("otp-section").style.display = "block";
}

// Simulate OTP Verification
function verifyOTP() {
    const otp = document.getElementById("otp").value;
    if (otp === "1234") {
        alert("OTP Verified!");
        window.location.href = "main.html";
    } else {
        alert("Invalid OTP");
    }
}

// Tic Tac Toe
const game = (function() {
    let currentPlayer = "X";
    const board = Array(9).fill(null);

    const render = () => {
        const tictactoe = document.getElementById("tictactoe");
        tictactoe.innerHTML = "";
        board.forEach((cell, index) => {
            const div = document.createElement("div");
            div.classList.add("cell");
            div.textContent = cell || "";
            div.onclick = () => makeMove(index);
            tictactoe.appendChild(div);
        });
    };

    const makeMove = (index) => {
        if (board[index]) return;
        board[index] = currentPlayer;
        currentPlayer = currentPlayer === "X" ? "O" : "X";
        render();
    };

    return { render };
})();

document.addEventListener("DOMContentLoaded", () => {
    const tictactoe = document.createElement("style");
    tictactoe.innerHTML = `
        #tictactoe {
            display: grid;
            grid-template-columns: repeat(3, 100px);
            grid-gap: 5px;
            justify-content: center;
        }
        .cell {
            width: 100px;
            height: 100px;
            background: #0073e6;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 24px;
            cursor: pointer;
        }
    `;
    document.head.appendChild(tictactoe);
    game.render();
});