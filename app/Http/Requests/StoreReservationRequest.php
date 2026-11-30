<?php

namespace App\Http\Requests;

use App\Models\Reservation;
use App\Models\TimeSlot;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'candidate_name' => ['required', 'string', 'max:100'],
            'slot_id' => ['required', 'integer', 'exists:time_slots,id'],
        ];
    }

    /**
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['candidate_name', 'slot_id'])) {
                    return;
                }

                $slot = TimeSlot::find($this->integer('slot_id'));

                if ($slot?->date->isBefore(today())) {
                    $validator->errors()->add('slot_id', 'No se puede reservar una fecha que ya pasó.');

                    return;
                }

                if ($slot !== null && Reservation::where('slot_id', $slot->id)->active()->exists()) {
                    $validator->errors()->add('slot_id', 'Ese horario ya está reservado. Consulta otra franja disponible.');
                }
            },
        ];
    }
}
