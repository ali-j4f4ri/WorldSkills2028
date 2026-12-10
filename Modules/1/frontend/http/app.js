
const username = document.getElementById("username");
const password = document.getElementById("password");
const form = document.getElementById("form");
const result = document.getElementById("result");

form.addEventListener("submit", (event) => {
    event.preventDefault();
    login();
});

async function login() {
    if (!username || !password || !result) {
        console.error("One or more HTML elements were not found.");
        return;
    }

    const payload = {
        username: username.value.trim(),
        password: password.value
    };

    console.log("Payload:", payload);

    if (!payload.username || !payload.password) {
        result.textContent = "Please enter username and password.";
        return;
    }

    try {
        result.textContent = "Logging in...";

        const response = await fetch("../../backend/http/login.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(payload)
        });

        const raw = await response.text();

        console.log("Status:", response.status);
        console.log("Raw response:", raw);

        const data = JSON.parse(raw);

        console.log("HTTP Status:", response.status);
        console.log("Server Response:", data);

        if (!response.ok) {
            throw new Error(data.message || "Login failed");
        }

        result.textContent = data.message;

        console.log("Logged in user:", data.data);

    } catch (error) {
        console.error("Login Error:", error);
        result.textContent = error.message;
    }
}

