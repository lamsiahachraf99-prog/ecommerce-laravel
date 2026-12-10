<?php

namespace App\Http\Requests;

use App\Services\Payment\PaymentGateway;
use App\Services\Payment\PaymentMethods;
use App\Support\Luhn;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // "4242 4242 4242 4242" and "4242-4242-4242-4242" are both fine.
        if (is_string($this->input('card_number'))) {
            $this->merge(['card_number' => preg_replace('/[\s-]+/', '', $this->input('card_number'))]);
        }
    }

    public function rules(): array
    {
        $gateway = app(PaymentGateway::class);

        $rules = [
            'payment_method' => ['required', 'string', Rule::in(array_keys(PaymentMethods::available($gateway)))],
        ];

        // Card details are only collected (and checked) when they are typed on our own page.
        if ($this->input('payment_method') === 'card' && $gateway->collectsCardOnSite()) {
            $rules += [
                'card_name' => ['required', 'string', 'max:100'],
                'card_number' => [
                    'bail', 'required', 'regex:/^\d{13,19}$/',
                    function (string $attribute, mixed $value, Closure $fail) {
                        if (! Luhn::isValid((string) $value)) {
                            $fail('The card number is not valid.');
                        }
                    },
                ],
                'card_expiry' => [
                    'bail', 'required', 'regex:#^(0[1-9]|1[0-2])/\d{2}$#',
                    function (string $attribute, mixed $value, Closure $fail) {
                        [$month, $year] = explode('/', (string) $value);

                        // A card is valid until the end of its expiry month.
                        if (Carbon::createFromDate(2000 + (int) $year, (int) $month, 1)->endOfMonth()->isPast()) {
                            $fail('The card has expired.');
                        }
                    },
                ],
                'card_cvc' => ['required', 'regex:/^\d{3,4}$/'],
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'payment_method.in' => 'Please choose one of the available payment methods.',
            'card_number.regex' => 'The card number must contain 13 to 19 digits.',
            'card_expiry.regex' => 'The expiry date must look like MM/YY.',
            'card_cvc.regex' => 'The CVC must contain 3 or 4 digits.',
        ];
    }

    public function attributes(): array
    {
        return [
            'payment_method' => 'payment method',
            'card_name' => 'cardholder name',
            'card_number' => 'card number',
            'card_expiry' => 'expiry date',
            'card_cvc' => 'CVC',
        ];
    }
}
