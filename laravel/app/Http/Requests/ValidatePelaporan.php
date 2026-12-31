<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ValidatePelaporan extends FormRequest
{

    public function authorize()
    {
        return true;
    }


    public function rules()
    {
        return [
            "tahunpajak" => "required|not_in:0",
            "masapajak"  => "required|not_in:0"
        ];
    }

    public function messages()
    {
        return [
            "tahunpajak.required" => "Tahun Pajak tidak diisi!",
            "masapajak.required" => "Masa Pajak tidak diisi!"
        ];
    }

}
