<?php

namespace App\Http\Requests\Admin;

use App\Models\Item;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:5', 'max:150'],
            'description' => ['required', 'string', 'min:20', 'max:5000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'capacity' => ['required', 'integer', 'min:1', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp', 'max:2048'],
            'status' => ['required', Rule::in(array_keys(Item::STATUS_LABELS))],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            /** @var Item $item */
            $item = $this->route('item');

            if (
                ! $validator->errors()->has('starts_at') &&
                $this->filled('starts_at')
            ) {
                $startsAt = Carbon::parse($this->input('starts_at'));

                if (! $startsAt->equalTo($item->starts_at) && $startsAt->isPast()) {
                    $validator->errors()->add(
                        'starts_at',
                        'Дата початку має бути в майбутньому.',
                    );
                }
            }

            if ($validator->errors()->has('capacity')) {
                return;
            }

            $activeApplications = $item->activeApplications()->count();

            if ((int) $this->input('capacity') < $activeApplications) {
                $validator->errors()->add(
                    'capacity',
                    "Кількість місць не може бути меншою за кількість активних заявок ({$activeApplications}).",
                );
            }
        });
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Вкажіть назву об’єкта.',
            'title.string' => 'Назва має бути текстом.',
            'title.min' => 'Назва має містити щонайменше 5 символів.',
            'title.max' => 'Назва не може перевищувати 150 символів.',
            'description.required' => 'Додайте опис об’єкта.',
            'description.string' => 'Опис має бути текстом.',
            'description.min' => 'Опис має містити щонайменше 20 символів.',
            'description.max' => 'Опис не може перевищувати 5000 символів.',
            'category_id.required' => 'Оберіть категорію.',
            'category_id.integer' => 'Обрано некоректну категорію.',
            'category_id.exists' => 'Обраної категорії не існує.',
            'starts_at.required' => 'Вкажіть дату й час початку.',
            'starts_at.date' => 'Некоректна дата початку.',
            'ends_at.required' => 'Вкажіть дату й час завершення.',
            'ends_at.date' => 'Некоректна дата завершення.',
            'ends_at.after' => 'Дата завершення має бути пізніше дати початку.',
            'capacity.required' => 'Вкажіть кількість місць.',
            'capacity.integer' => 'Кількість місць має бути цілим числом.',
            'capacity.min' => 'Кількість місць має бути не меншою за 1.',
            'capacity.max' => 'Кількість місць не може перевищувати 10 000.',
            'image.image' => 'Файл має бути зображенням.',
            'image.mimes' => 'Підтримуються лише формати JPEG, PNG або WebP.',
            'image.max' => 'Зображення не може перевищувати 2 МБ.',
            'status.required' => 'Оберіть статус.',
            'status.in' => 'Обрано некоректний статус.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'назва',
            'description' => 'опис',
            'category_id' => 'категорія',
            'starts_at' => 'дата початку',
            'ends_at' => 'дата завершення',
            'capacity' => 'кількість місць',
            'image' => 'зображення',
            'status' => 'статус',
        ];
    }
}
