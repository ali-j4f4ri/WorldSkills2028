async function logout() {
    try {
        const response = await fetch("../../backend/http/logout.php", {
            method: "POST",
            credentials: "include"
        });

        if (response.ok) {
            window.location.replace("login.html");
        } else {
            console.error("Logout failed:", response.status);
        }

    } catch (error) {
        console.error(error);
    }
}

const btn = document.getElementById("logout");

btn.addEventListener("click", logout);