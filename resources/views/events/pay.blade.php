<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GMA - Reserve Event Seat</title>
    <link rel="icon" href="/Global_Mobile_Association_Logo__1_-removebg-preview.png" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(-45deg, #020617, #004d40, #1e3a8a, #4c1d95, #020617);
            background-size: 200% 200%;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        #card-element {
            background: rgba(0, 0, 0, 0.03);
            border: 1px solid rgba(0, 106, 106, 0.2);
            border-radius: 12px;
            padding: 16px;
            transition: all 0.2s ease;
        }
        #card-element.StripeElement--focus {
            background: #ffffff;
            border-color: #006a6a;
            box-shadow: 0 0 0 3px rgba(0, 106, 106, 0.15);
        }
        #card-element.StripeElement--invalid {
            border-color: #ef4444;
        }
    </style>
</head>
<body>
    <div class="bg-white/95 backdrop-blur-xl border border-white/80 rounded-3xl p-8 max-w-md w-full shadow-2xl">
        <div class="flex items-center justify-between mb-6">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-teal-50 text-teal-700 border border-teal-100">
                Event Seat Reservation
            </span>
            <a href="{{ route('member.events') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600 transition-colors">
                ← Back to Events
            </a>
        </div>

        <h1 class="text-2xl font-extrabold text-slate-900 leading-tight">{{ $event->title }}</h1>

        <div class="mt-3 space-y-1.5 text-xs text-slate-500">
            <div><strong class="text-slate-700">Date:</strong> {{ $event->start_date->format('M d, Y \a\t g:i A') }}</div>
            @if($event->address || $event->hall_name)
                <div><strong class="text-slate-700">Location:</strong> {{ collect([$event->hall_name, $event->address])->filter()->implode(', ') }}</div>
            @endif
        </div>

        @if($event->description)
            <p class="mt-4 text-xs text-slate-600 leading-relaxed bg-slate-50 border border-slate-100 rounded-xl p-3 max-h-28 overflow-y-auto">
                {{ $event->description }}
            </p>
        @endif

        <div class="my-6 py-4 px-5 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between">
            <div>
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Ticket Price</div>
                <div class="text-xs text-slate-500 mt-0.5">One-time seat reservation</div>
            </div>
            <div class="text-3xl font-extrabold text-slate-900">{{ $event->formattedPrice() }}</div>
        </div>

        <form id="event-payment-form" class="space-y-4">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Card Details</label>
                <div id="card-element"></div>
                <div id="card-errors" class="text-xs text-red-500 mt-2 min-h-[18px]" role="alert"></div>
            </div>

            <div class="rounded-xl bg-amber-50/80 border border-amber-200/80 p-3.5">
                <label class="flex items-start gap-2.5 cursor-pointer select-none">
                    <input type="checkbox" id="terms-checkbox" required
                           class="mt-0.5 h-4 w-4 rounded border-amber-300 text-[#006a6a] focus:ring-[#006a6a]">
                    <span class="text-xs text-amber-900 leading-relaxed">
                        <strong>No-Refund Policy:</strong> I agree to the Terms &amp; Conditions and understand that all paid event ticket purchases are final and non-refundable.
                    </span>
                </label>
            </div>

            <button type="submit" id="submit-btn" disabled
                    class="w-full py-3.5 px-6 rounded-xl bg-[#006a6a] hover:bg-[#005555] text-white font-bold text-sm shadow-lg shadow-teal-900/20 transition-all cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed">
                <span id="button-text">Pay {{ $event->formattedPrice() }} &amp; Reserve Seat</span>
            </button>

            <p class="text-[11px] text-center text-slate-400">
                Secured by Stripe. Your seat is reserved immediately upon payment confirmation.
            </p>
        </form>
    </div>

    <script src="https://js.stripe.com/v3/"></script>
    <script>
        const stripe = Stripe(@json($stripeKey));
        const elements = stripe.elements();
        const cardElement = elements.create('card', {
            style: {
                base: {
                    fontSize: '15px',
                    color: '#0f172a',
                    fontFamily: 'Inter, sans-serif',
                    '::placeholder': { color: '#94a3b8' },
                },
                invalid: { color: '#ef4444' },
            },
        });
        cardElement.mount('#card-element');

        const errorEl = document.getElementById('card-errors');
        const submitBtn = document.getElementById('submit-btn');
        const buttonText = document.getElementById('button-text');
        const termsCheckbox = document.getElementById('terms-checkbox');

        termsCheckbox.addEventListener('change', function () {
            submitBtn.disabled = !termsCheckbox.checked;
        });

        cardElement.on('change', function (event) {
            errorEl.textContent = event.error ? event.error.message : '';
        });

        document.getElementById('event-payment-form').addEventListener('submit', async function (e) {
            e.preventDefault();
            if (!termsCheckbox.checked) {
                errorEl.textContent = 'Please accept the no-refund Terms & Conditions before paying.';
                return;
            }
            submitBtn.disabled = true;
            buttonText.textContent = 'Processing payment...';
            errorEl.textContent = '';

            const { error, paymentIntent } = await stripe.confirmCardPayment(@json($clientSecret), {
                payment_method: {
                    card: cardElement,
                    billing_details: {
                        name: @json($user->name),
                        email: @json($user->email),
                    },
                },
            });

            if (error) {
                errorEl.textContent = error.message;
                submitBtn.disabled = false;
                buttonText.textContent = 'Pay {{ $event->formattedPrice() }} & Reserve Seat';
                return;
            }

            if (paymentIntent && paymentIntent.status === 'succeeded') {
                buttonText.textContent = 'Reserving your seat...';
                const successUrl = new URL(@json(route('member.events.checkout.success', $event)));
                successUrl.searchParams.set('payment_intent', paymentIntent.id);
                window.location.href = successUrl.toString();
            }
        });
    </script>
</body>
</html>
