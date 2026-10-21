<div
    class="ap-popup"
    id="ApexEmailPopup"
    hidden
    data-ap-email-popup
    data-delay-ms="5000"
    data-storage-key="ap_email_popup_v1"
    data-endpoint="{{ route('newsletter.store') }}"
>
    <div class="ap-popup__backdrop" data-ap-email-popup-close tabindex="-1"></div>

    <div
        class="ap-popup__dialog"
        role="dialog"
        aria-modal="true"
        aria-labelledby="ApexEmailPopupTitle"
        aria-describedby="ApexEmailPopupText"
    >
        <button type="button" class="ap-popup__close" data-ap-email-popup-close aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>

        <div data-ap-email-popup-form-view>
            <p class="ap-popup__eyebrow">First order offer</p>
            <h2 class="ap-popup__title" id="ApexEmailPopupTitle">Get 10% off your first order</h2>
            <p class="ap-popup__text" id="ApexEmailPopupText">
                Join the Northline list for catalogue updates and a one-time 10% code on your first order.
            </p>

            <form class="ap-popup__form" data-ap-email-popup-form>
                @csrf
                <label class="sr-only" for="ApexEmailPopupEmail">Email</label>
                <input
                    id="ApexEmailPopupEmail"
                    type="email"
                    name="email"
                    class="ap-popup__input"
                    placeholder="Email address"
                    autocomplete="email"
                    required
                >
                <button type="submit" class="ap-popup__submit">Unlock 10% off</button>
                <p class="ap-popup__error" data-ap-email-popup-error hidden></p>
            </form>

            <p class="ap-popup__fine">
                Unsubscribe anytime. By signing up you agree to receive product updates.
            </p>
        </div>

        <div data-ap-email-popup-success hidden>
            <p class="ap-popup__eyebrow">You’re in</p>
            <h2 class="ap-popup__title">Your code is ready</h2>
            <p class="ap-popup__text">Use this code at checkout for 10% off your first order:</p>
            <p class="ap-popup__code" data-ap-email-popup-code>FIRST10</p>
            <button type="button" class="ap-popup__submit" data-ap-email-popup-close>Continue shopping</button>
            <p class="ap-popup__fine">One-time use per customer.</p>
        </div>
    </div>
</div>
