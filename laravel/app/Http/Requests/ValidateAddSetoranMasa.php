<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidateAddSetoranMasa extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            "tahunpajak" => "required|not_in:0",
            "masapajak"  => "required|not_in:0",
            "pokok"      => "required",
            "denda"      => "required",
            "kenaikan"   => "required",
            "bunga"      => "required"
        ];
    }

    public function messages()
    {
        return [
            "tahunpajak.required" => "Tahun Pajak tidak diisi!",
            "masapajak.required" => "Masa Pajak tidak diisi!",
            "pokok.required"     => "Pokok tidak diisi!",
            "denda.required"     => "Denda tidak diisi!",
            "kenaikan.required"  => "kenaikan tidak diisi!",
            "bunga.required"     => "Bunga tidak diisi!"
        ];
    }
}
