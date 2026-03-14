document.querySelectorAll(".like-btn").forEach(button => {

    button.addEventListener("click", async () => {

        const postId = button.dataset.post;

        const response = await fetch("/handlers/like_post.php",{
            method:"POST",
            headers:{
                "Content-Type":"application/json"
            },
            body:JSON.stringify({post_id:postId})
        });

        const data = await response.json();

        if(data.success){

            document.getElementById("like-count").textContent = data.likes;

        }

    });

});