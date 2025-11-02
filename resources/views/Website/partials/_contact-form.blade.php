<form class="form-call-back scrolling-effect effectRight" action="{{ route('website.saveConatct') }}" method="post">
    @csrf
    <div class="tf-grid-layout row gap_20 mb_20">
        <fieldset class="">
            <label for="fullName" class="text-button text_primary-color fw-7 mb_8">{{ __('website.name') }}</label>
            <input class="" id="fullName" type="text" placeholder="{{ __('website.name') }}" name="name"
                tabindex="2" value="{{ old('name') }}" aria-required="true" required="">
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
        </fieldset>
        <fieldset class="">
            <label for="email"
                class="text-button text_primary-color fw-7 mb_8">{{ __('website.email') }}</label>
            <input class="" id="email" type="email" placeholder="{{ __('website.email') }}"
                name="email" tabindex="2" value="{{ old('email') }}" aria-required="true" required="">
                @error('email')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
        </fieldset>
    </div>
    <div class="tf-grid-layout sm-col-2 gap_20 mb_24">
        <fieldset class="">
            <label for="phone" class="text-button text_primary-color fw-7 mb_8">{{ __('website.phone') }}</label>
                   
            <input class="" id="phone" type="number" placeholder="{{ __('website.phone') }}"
                name="phone" tabindex="2" value="{{ old('phone') }}" aria-required="true" required="">
                @error('phone')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
        </fieldset>
        <fieldset class="">
            <label for="message" class="text-button text_primary-color fw-7 mb_8">{{ __('website.message') }}</label>
            <textarea class="" id="message" placeholder="{{ __('website.message') }}" name="message" tabindex="2" aria-required="true" required="">{{ old('message') }}</textarea>
                @error('message')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
        </fieldset>
        {{-- <div>
            <div class="text-button text_primary-color mb_8">How Can We Help You?</div>
            <div class="nice-select" tabindex="0">
                <span class="current">Investing in Real Estate</span>
                <ul class="list">
                    <li data-value class="option selected">Investing in Real Estate</li>
                    <li data-value="buying" class="option">Buying a Home</li>
                    <li data-value="selling" class="option">Selling a Property</li>
                    <li data-value="financing" class="option">Financing Options</li>
                    <li data-value="Other" class="option">Other</li>
                </ul>
            </div>
        </div> --}}
    </div>

    <button class="tf-btn btn-bg-1 btn-px-28 w-full" type="submit">
        <span>{{ __('website.get_a_call_back') }}</span>
        <span class="bg-effect"></span>
    </button>
</form>