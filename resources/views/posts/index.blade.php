@auth
    <form method="POST" action="{{ route('logout') }}" style="text-align:right; margin-bottom:20px;">
        @csrf
        <button type="submit">Logout</button>
    </form>
@endauth

@foreach($posts as $post)
<div style="margin-bottom:20px">

    <h2>{{ $post['title']['rendered'] }}</h2>

    {!! $post['content']['rendered'] !!}

    @auth
        <!-- WHEN USER IS LOGGED IN -->
        <button
            class="vote-btn"
            data-id="{{ $post['id'] }}"
            data-type="up"
        >
            👍 <span>{{ $post['votes']['upvotes'] }}</span>
        </button>

        <button
            class="vote-btn"
            data-id="{{ $post['id'] }}"
            data-type="down"
        >
            👎 <span>{{ $post['votes']['downvotes'] }}</span>
        </button>
    @else
        <p style="color:gray">
            <a href="{{ route('login') }}">Login</a> to vote

            OR
            
           <a href="{{ route('register') }}">Register</a>
        </p>
    @endauth

</div>
@endforeach


<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.vote-btn').forEach(button => {

        button.addEventListener('click', function () {

            @guest
                window.location.href = "{{ route('login') }}";
                return;
            @endguest

            const postWrapper = this.closest('div');

            fetch("{{ url('/vote') }}", {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    "Accept": "application/json",
                    "Content-Type": "application/json"
                },
                body: JSON.stringify({
                    post_id: this.dataset.id,
                    type: this.dataset.type
                })
            })
            .then(res => res.json())
            .then(data => {
                //Update BOTH counts (no undefined)
                postWrapper.querySelector('[data-type="up"] span').innerText = data.upvotes;
                postWrapper.querySelector('[data-type="down"] span').innerText = data.downvotes;
            })
            .catch(err => {
                console.error(err);
                alert("Vote failed");
            });

        });

    });

});
</script>