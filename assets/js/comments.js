let form = document.getElementById("comment-form");

if (form) {

    form.addEventListener("submit", async function(e) {

        e.preventDefault();

        const formData = new FormData(form);

        const response = await fetch("/handlers/comment_add.php", {
            method: "POST",
            body: formData
        });

        const data = await response.json();

        if (data.success) {

            const commentHTML = `
            <div class="comment">

                <p class="comment-author">
                    ${data.username}
                </p>

                <p class="comment-text">
                    ${data.content}
                </p>

                <p class="comment-date">
                    ${data.date}
                </p>

            </div>
            `;

            document
                .getElementById("comments-list")
                .insertAdjacentHTML("afterbegin", commentHTML);

            form.reset();
        }

    });

}