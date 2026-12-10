async function checkAuth() {
    try {
        const response = await fetch(
            "../../backend/http/check_auth.php",
            {
                credentials: "include"
            }
        );

        if (!response.ok) {
            window.location.replace("login.html");
        }

    } catch (error) {
        console.error(error);
        window.location.replace("login.html");
    }
}

checkAuth();