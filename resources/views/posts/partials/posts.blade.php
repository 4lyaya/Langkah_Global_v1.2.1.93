@foreach ($posts as $post)
    @include('posts.partials.post-card', ['post' => $post])
@endforeach

{{-- <script>
    async function toggleLike(event, postId, isLiked) {
        event.preventDefault(); // <--- ini penting, biar gak reload & gak render JSON

        const url = `/posts/${postId}/${isLiked ? 'unlike' : 'like'}`;
        const method = isLiked ? 'DELETE' : 'POST';

        const res = await fetch(url, {
            method,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            }
        });

        const data = await res.json();

        const icon = document.getElementById(`heart-icon-${postId}`);
        const count = document.getElementById(`likes-count-${postId}`);
        const btn = document.getElementById(`like-btn-${postId}`);

        if (data.liked) {
            icon.classList.remove('far');
            icon.classList.add('fas', 'text-red-600');
            btn.setAttribute('onclick', `toggleLike(event, ${postId}, true)`);
        } else {
            icon.classList.remove('fas', 'text-red-600');
            icon.classList.add('far');
            btn.setAttribute('onclick', `toggleLike(event, ${postId}, false)`);
        }

        count.textContent = data.likes_count;
    }
</script> --}}
