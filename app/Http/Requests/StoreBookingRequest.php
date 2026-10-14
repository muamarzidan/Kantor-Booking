<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\AssetStatus;
use App\Enums\BookingStatus;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $maxAdvanceDays = (int) config('booking.max_advance_days', 90);
        $maxAdvanceDate = today()->addDays($maxAdvanceDays)->toDateString();

        return [
            'asset_id' => [
                'required',
                'integer',
                Rule::exists('assets', 'id')
                    ->whereNull('deleted_at')
                    ->whereNot('status', AssetStatus::MAINTENANCE->value),
            ],
            'start_date' => [
                'required',
                'date',
                'after_or_equal:today',
                'before_or_equal:'.$maxAdvanceDate,
            ],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],
            'start_time' => [
                'nullable',
                'date_format:H:i',
            ],
            'end_time' => [
                'nullable',
                'date_format:H:i',
            ],
            'reason' => ['required', 'string', 'max:1500'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $user = $this->user();
            if ($user) {
                $maxPending = (int) config('booking.max_pending_per_user', 5);
                $pendingCount = $user->bookings()->where('status', BookingStatus::PENDING)->count();
                if ($pendingCount >= $maxPending) {
                    $v->errors()->add(
                        'asset_id',
                        "Anda masih memiliki {$pendingCount} pengajuan yang menunggu persetujuan. Tunggu hingga diproses oleh admin sebelum mengajukan baru."
                    );

                    return;
                }
            }

            if (! $this->filled('asset_id') || ! $this->filled('start_date')) {
                return;
            }

            $startDate = (string) $this->input('start_date');
            $endDate = (string) ($this->input('end_date') ?: $startDate);
            $startTime = (string) ($this->input('start_time') ?: '08:00');
            $endTime = (string) ($this->input('end_time') ?: '17:00');

            try {
                $start = Carbon::parse($startDate.' '.$startTime);
                $end = Carbon::parse($endDate.' '.$endTime);
            } catch (\Throwable) {
                $v->errors()->add('start_date', 'Format tanggal atau jam tidak valid.');

                return;
            }

            if ($end->lessThanOrEqualTo($start)) {
                $v->errors()->add('end_time', 'Waktu selesai harus lebih besar dari waktu mulai.');

                return;
            }

            $minMinutes = (int) config('booking.min_duration_minutes', 30);
            if ($start->diffInMinutes($end) < $minMinutes) {
                $v->errors()->add('end_time', "Durasi peminjaman minimal {$minMinutes} menit.");

                return;
            }

            $maxDays = (int) config('booking.max_duration_days', 14);
            if ($start->diffInDays($end) > $maxDays) {
                $v->errors()->add('end_date', "Durasi peminjaman maksimal {$maxDays} hari.");

                return;
            }

            $conflict = Booking::hasConflict(
                (int) $this->input('asset_id'),
                $start,
                $end,
                null,
                true
            );

            if ($conflict) {
                $v->errors()->add(
                    'asset_id',
                    'Jadwal bentrok. Aset ini sudah dipesan pada rentang jam tersebut. Silakan pilih jam atau aset lain.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'asset_id.required' => 'Pilih aset yang ingin dipinjam.',
            'asset_id.exists' => 'Aset yang dipilih tidak tersedia atau sedang masa pemeliharaan.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'start_date.after_or_equal' => 'Tanggal mulai tidak boleh di masa lalu.',
            'start_date.before_or_equal' => 'Pemesanan hanya dapat dilakukan maksimal 90 hari ke depan.',
            'end_date.after_or_equal' => 'Tanggal selesai harus setelah atau sama dengan tanggal mulai.',
            'reason.required' => 'Keperluan peminjaman wajib diisi.',
        ];
    }
}
