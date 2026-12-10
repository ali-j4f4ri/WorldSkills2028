async function checkGuest() {
    try {
        const response = await fetch(
            "../../backend/http/check_auth.php",
            {
                credentials: "include"
            }
        );

        if (response.ok) {
            window.location.replace("read.html");
        }

    } catch (error) {
        console.error(error);
    }
}

checkGuest();