<div id="search-trigger" class="search-input-wrap">

    <div class="container">

        <button
            type="button"
            class="close"
            aria-label="Close"
        >
            ×
        </button>

        <form action="{{ route('search') }}" method="GET">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Search..."
            >

            <button type="submit">
                Search
            </button>
        </form>

    </div>

</div>