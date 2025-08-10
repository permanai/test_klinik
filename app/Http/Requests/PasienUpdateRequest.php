<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PasienUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules()
{
    return [
        'nomorRm' => 'nullable|string|max:10',
        'nama' => 'required|string|max:255',
        'sex' => 'required|string|in:L,P',
        'tglLahir' => 'required|date',
        'golDarah' => 'nullable|string|in:A,B,AB,O,Tidak Tahu',
        'noKtp' => 'required|string|max:16',
        'noHp' => 'nullable|string|max:15',
        'jnsPeserta' => 'required|in:1,2',
        'noKartu' => 'nullable|string|max:20',
        'alamat' => 'nullable|string|max:255',
        'KD_KELURAHAN' => 'required|exists:kelurahans,KD_KELURAHAN',
        'pstProl' => 'required|boolean',
        'pstPrb' => 'required|boolean',
        'aktif' => 'required|boolean',
        'ketAktif' => 'required|boolean',
    ];
}

}
