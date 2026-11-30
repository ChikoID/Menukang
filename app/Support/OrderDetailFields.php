<?php

namespace App\Support;

use App\Models\WorkerType;
use Illuminate\Validation\Rule;

/**
 * Isian khusus per jenis tukang pada form pesanan. Nilainya disimpan di kolom JSON
 * `orders.details`; satu definisi di sini dipakai untuk form, validasi, dan tampilan.
 *
 * Jenis tukang dikenali dari namanya ("bangunan" / "kebun"). Jenis lain tidak punya isian khusus.
 */
class OrderDetailFields
{
    /**
     * @return 'bangunan'|'kebun'|null
     */
    public static function categoryOf(?WorkerType $workerType): ?string
    {
        $name = mb_strtolower($workerType?->name ?? '');

        return match (true) {
            str_contains($name, 'bangunan') => 'bangunan',
            str_contains($name, 'kebun') => 'kebun',
            default => null,
        };
    }

    /**
     * Field definitions for the worker type.
     *
     * @return list<array{key: string, label: string, type: 'select'|'number'|'checkbox', required: bool, options?: array<string, string>, suffix?: string, help?: string}>
     */
    public static function for(?WorkerType $workerType): array
    {
        return match (self::categoryOf($workerType)) {
            'bangunan' => [
                [
                    'key' => 'job_type',
                    'label' => 'Jenis pekerjaan',
                    'type' => 'select',
                    'required' => true,
                    'options' => [
                        'renovasi' => 'Renovasi ruangan',
                        'atap' => 'Perbaikan atap / bocor',
                        'dinding' => 'Perbaikan dinding / retak',
                        'lantai' => 'Lantai / keramik',
                        'pengecoran' => 'Pengecoran',
                        'lainnya' => 'Lainnya',
                    ],
                ],
                [
                    'key' => 'area_m2',
                    'label' => 'Perkiraan luas area',
                    'type' => 'number',
                    'required' => false,
                    'suffix' => 'm²',
                ],
                [
                    'key' => 'floor_count',
                    'label' => 'Jumlah lantai bangunan',
                    'type' => 'number',
                    'required' => false,
                    'suffix' => 'lantai',
                ],
                [
                    'key' => 'materials_ready',
                    'label' => 'Material sudah tersedia di lokasi',
                    'type' => 'checkbox',
                    'required' => false,
                    'help' => 'Centang jika Anda sudah membeli material sendiri.',
                ],
            ],
            'kebun' => [
                [
                    'key' => 'job_type',
                    'label' => 'Jenis pekerjaan',
                    'type' => 'select',
                    'required' => true,
                    'options' => [
                        'pemangkasan' => 'Pemangkasan pohon',
                        'potong_rumput' => 'Potong rumput',
                        'penanaman' => 'Penanaman bibit',
                        'pembuatan_taman' => 'Pembuatan taman',
                        'lainnya' => 'Lainnya',
                    ],
                ],
                [
                    'key' => 'area_m2',
                    'label' => 'Perkiraan luas lahan',
                    'type' => 'number',
                    'required' => false,
                    'suffix' => 'm²',
                ],
                [
                    'key' => 'tree_count',
                    'label' => 'Jumlah pohon / tanaman',
                    'type' => 'number',
                    'required' => false,
                    'suffix' => 'batang',
                ],
                [
                    'key' => 'near_building',
                    'label' => 'Pohon atau tanaman dekat bangunan / kabel',
                    'type' => 'checkbox',
                    'required' => false,
                    'help' => 'Membantu tukang menilai risiko, misalnya akar yang bisa merusak bangunan.',
                ],
                [
                    'key' => 'waste_disposal',
                    'label' => 'Perlu membuang limbah pangkasan',
                    'type' => 'checkbox',
                    'required' => false,
                ],
            ],
            default => [],
        };
    }

    /**
     * Validation rules for `details.*`.
     *
     * @return array<string, array<int, mixed>>
     */
    public static function rules(?WorkerType $workerType): array
    {
        $rules = ['details' => ['nullable', 'array']];

        foreach (self::for($workerType) as $field) {
            $rules['details.'.$field['key']] = match ($field['type']) {
                'select' => [$field['required'] ? 'required' : 'nullable', 'string', Rule::in(array_keys($field['options'] ?? []))],
                'number' => [$field['required'] ? 'required' : 'nullable', 'integer', 'min:0', 'max:100000'],
                'checkbox' => ['boolean'],
            };
        }

        return $rules;
    }

    /**
     * Only the known fields, with checkboxes normalised to booleans and numbers to integers.
     *
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public static function clean(?WorkerType $workerType, array $input): array
    {
        $details = [];

        foreach (self::for($workerType) as $field) {
            $value = $input[$field['key']] ?? null;

            $details[$field['key']] = match ($field['type']) {
                'checkbox' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
                'number' => $value === null || $value === '' ? null : (int) $value,
                default => $value,
            };
        }

        return $details;
    }

    /**
     * Stored details as label/value pairs for display; empty values are skipped.
     *
     * @param  array<string, mixed>|null  $details
     * @return list<array{label: string, value: string}>
     */
    public static function describe(?WorkerType $workerType, ?array $details): array
    {
        $rows = [];

        foreach (self::for($workerType) as $field) {
            $value = $details[$field['key']] ?? null;

            if ($value === null || $value === '') {
                continue;
            }

            $rows[] = [
                'label' => $field['label'],
                'value' => match ($field['type']) {
                    'select' => $field['options'][$value] ?? (string) $value,
                    'checkbox' => $value ? 'Ya' : 'Tidak',
                    'number' => number_format((int) $value, 0, ',', '.').(isset($field['suffix']) ? ' '.$field['suffix'] : ''),
                },
            ];
        }

        return $rows;
    }

    /**
     * Example photos (paths under public/images) showing what a useful object photo
     * and surroundings photo look like for this kind of job.
     *
     * @return array{object: string, surroundings: string}
     */
    public static function examplePhotos(?WorkerType $workerType): array
    {
        return self::categoryOf($workerType) === 'kebun'
            ? ['object' => 'examples/garden-example-02.jpg', 'surroundings' => 'examples/garden-example-01.jpg']
            : ['object' => 'examples/construction-example-02.jpg', 'surroundings' => 'examples/construction-example-01.jpg'];
    }
}
