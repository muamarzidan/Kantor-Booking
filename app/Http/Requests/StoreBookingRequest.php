<?php

namespace App\Http\Requests;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'asset_id' => ['required', 'exists:assets,id'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1500'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->filled(['asset_id', 'start_date', 'end_date'])) {
                $conflict = Booking::hasConflict(
                    (int) $this->asset_id,
                    (string) $this->start_date,
                    (string) $this->end_date,
                    null,
                    true
                );

                if ($conflict) {
                    $validator->errors()->add(
                        'asset_id',
                        'Aset ini sudah dibooking pada rentang waktu tersebut. Silakan pilih waktu lain atau lihat kalender untuk cek ketersediaan.'
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu.',
            'end_date.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
        ];
    }
}
