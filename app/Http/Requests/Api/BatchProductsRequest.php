<?php

namespace App\Http\Requests\Api;

use App\Support\ApiResponse;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response;

class BatchProductsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'ids' => ['required', 'array', 'max:100'],
            'ids.*' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ids.required' => 'Trường danh sách mã định danh là bắt buộc.',
            'ids.array' => 'Trường danh sách mã định danh phải là một mảng.',
            'ids.max' => 'Danh sách mã định danh tối đa 100 sản phẩm mỗi lần truy vấn.',
            'ids.*.required' => 'Mã định danh sản phẩm không được để trống.',
            'ids.*.integer' => 'Mã định danh sản phẩm phải là số nguyên dương.',
            'ids.*.min' => 'Mã định danh sản phẩm phải là số nguyên dương.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            ApiResponse::error(
                'Dữ liệu yêu cầu không hợp lệ',
                Response::HTTP_UNPROCESSABLE_ENTITY,
                $validator->errors()->toArray(),
            )
        );
    }
}
