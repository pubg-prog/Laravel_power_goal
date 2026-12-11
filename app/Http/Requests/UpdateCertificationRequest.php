<?php

namespace App\Http\Requests;

use App\Certification;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class UpdateCertificationRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('pcerti_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'cert_name' => [
                'required',
               
            ],
        ];
    }
}
