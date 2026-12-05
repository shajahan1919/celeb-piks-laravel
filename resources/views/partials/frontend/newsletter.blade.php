<div class="sidebar-widget">

    <div class="widget-newsletter newsletter-layout1 box-border-dark-1">

        <h2 class="title">
            {{ \App\Models\SiteSetting::getValue('newsletter_title', 'NEWSLETTER THAT MAKES YOU HUNGRY!') }}
        </h2>

        <div class="sub-title">
            {{ \App\Models\SiteSetting::getValue('newsletter_description', 'Sign Up for free') }}
        </div>

        @if(session('newsletter_success'))

            <div class="alert alert-success mt-3">
                {{ session('newsletter_success') }}
            </div>

        @endif

        @if($errors->has('email'))

            <div class="alert alert-danger mt-3">
                {{ $errors->first('email') }}
            </div>

        @endif

        <form
            action="{{ route('newsletter.subscribe') }}"
            method="POST"
            class="newsletter-form"
        >

            @csrf

            <input
                type="email"
                name="email"
                class="email-input"
                placeholder="Email Address"
                value="{{ old('email') }}"
                required
            >

            <button
                type="submit"
                class="axil-btn axil-btn-fill axil-btn-dark-fixed w-100 axil-btn-bold"
            >
                {{ \App\Models\SiteSetting::getValue('newsletter_button_text', 'Subscribe') }}
                <i class="solid-navigation"></i>
            </button>

        </form>

    </div>

</div>