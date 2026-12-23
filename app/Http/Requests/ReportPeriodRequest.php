<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Validator;

class ReportPeriodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ];
    }

    public function messages(): array
    {
        return [
            'from.date_format' => 'Format tanggal awal tidak valid.',
            'to.date_format' => 'Format tanggal akhir tidak valid.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            // Dicek setelah nilai bawaan dihitung, sehingga kasus "hanya to yang diisi" ikut tertangkap.
            if ($this->periodStart()->gt($this->periodEnd())) {
                $validator->errors()->add('to', 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.');
            }
        });
    }

    public function periodStart(): Carbon
    {
        if ($this->filled('from')) {
            return Carbon::createFromFormat('Y-m-d', $this->input('from'))->startOfDay();
        }

        // Bila hanya tanggal akhir yang diisi, mulai dari awal bulan tanggal akhir itu.
        return $this->periodEnd()->startOfMonth();
    }

    public function periodEnd(): Carbon
    {
        return $this->filled('to')
            ? Carbon::createFromFormat('Y-m-d', $this->input('to'))->endOfDay()
            : now()->endOfDay();
    }
}
