
const postsContainer = document.getElementById("posts");

async function getPosts() {

    try {

        postsContainer.textContent = "Loading posts...";

        const response = await fetch("../../backend/http/posts.php");

        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || "Failed to get posts");
        }

        postsContainer.innerHTML = "";

        if (data.data.length === 0) {
            postsContainer.textContent = "No posts available.";
            return;
        }

        data.data.forEach(post => {

            const article = document.createElement("article");

            const title = document.createElement("h2");
            title.textContent = post.title;

            const content = document.createElement("p");
            content.textContent = post.content;

            const author = document.createElement("small");
            author.textContent = `Written by: ${post.author}`;

            article.append(title, content, author);

            postsContainer.appendChild(article);

        });

    } catch (error) {

        console.error(error);
        postsContainer.textContent = error.message;

    }
}

getPosts();
