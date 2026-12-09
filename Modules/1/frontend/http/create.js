
        const form = document.getElementById("postForm");

        const title = document.getElementById("title");
        const author = document.getElementById("author");
        const content = document.getElementById("content");

        const result = document.getElementById("result");

        form.addEventListener("submit", (event) => {
            event.preventDefault();
            createPost();
        });

        async function createPost() {

            const postData = {
                title: title.value.trim(),
                author: author.value.trim(),
                content: content.value.trim()
            };

            try {

                result.textContent = "Creating post...";

                const response = await fetch("../../backend/http/post.php", {
                    method: "POST",

                    headers: {
                        "Content-Type": "application/json"
                    },

                    body: JSON.stringify(postData)
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(data.message);
                }

                result.textContent = data.message;

                console.log("Created Post:", data.data);

                form.reset();

            } catch (error) {

                console.error("Error:", error);
                result.textContent = error.message;

            }
        }
