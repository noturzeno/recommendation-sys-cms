<?php

namespace App\Services\Admin;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class CustomerCsvImportService
{
    public const MAX_ROWS = 500;

    protected CustomerService $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    /**
     * @return array{imported: int, failed: int, errors: array<int, array{row: int, message: string}>}
     */
    public function importFromUpload(UploadedFile $file, ?Request $request = null): array
    {
        $rows = $this->readRows($file);
        if ($rows === []) {
            return [
                'imported' => 0,
                'failed' => 0,
                'errors' => [['row' => 0, 'message' => 'The file is empty.']],
            ];
        }

        $header = array_shift($rows);
        $columnMap = $this->mapHeaders($header);

        if (! isset($columnMap['name'], $columnMap['email'])) {
            throw ValidationException::withMessages([
                'file' => 'CSV must include columns for name and email (header row).',
            ]);
        }

        if ($rows === []) {
            return [
                'imported' => 0,
                'failed' => 0,
                'errors' => [['row' => 0, 'message' => 'No data rows after the header.']],
            ];
        }

        $seenEmails = [];
        $imported = 0;
        $failed = 0;
        $errors = [];
        $dataRowIndex = 1;

        foreach ($rows as $line) {
            $dataRowIndex++;
            if ($this->rowIsEmpty($line)) {
                continue;
            }

            if ($imported + $failed >= self::MAX_ROWS) {
                $errors[] = [
                    'row' => $dataRowIndex,
                    'message' => 'Row limit of '.self::MAX_ROWS.' reached; remaining lines were not processed.',
                ];
                break;
            }

            $name = $this->cell($line, $columnMap['name'] ?? null);
            $email = $this->cell($line, $columnMap['email'] ?? null);

            if ($name === '' || $email === '') {
                $failed++;
                $errors[] = ['row' => $dataRowIndex, 'message' => 'Name and email are required.'];

                continue;
            }

            $emailKey = strtolower(trim($email));
            if (isset($seenEmails[$emailKey])) {
                $failed++;
                $errors[] = ['row' => $dataRowIndex, 'message' => 'Duplicate email in this file (already used on row '.$seenEmails[$emailKey].').'];

                continue;
            }
            $seenEmails[$emailKey] = $dataRowIndex;

            $payload = [
                'name' => $name,
                'email' => $email,
            ];

            if (isset($columnMap['phone'])) {
                $phone = $this->cell($line, $columnMap['phone']);
                if ($phone !== '') {
                    $payload['phone'] = $phone;
                }
            }

            if (isset($columnMap['dob'])) {
                $dob = $this->cell($line, $columnMap['dob']);
                if ($dob !== '') {
                    $payload['dob'] = $this->normalizeDate($dob);
                }
            }

            $validator = Validator::make($payload, [
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:customers,email',
                'phone' => 'nullable|string|max:20',
                'dob' => 'nullable|date|before:today',
            ]);

            if ($validator->fails()) {
                $failed++;
                $errors[] = [
                    'row' => $dataRowIndex,
                    'message' => collect($validator->errors()->all())->first() ?? 'Validation failed.',
                ];

                continue;
            }

            try {
                $this->customerService->createCustomer($validator->validated(), $request);
                $imported++;
            } catch (\Throwable $e) {
                $failed++;
                $errors[] = [
                    'row' => $dataRowIndex,
                    'message' => $e->getMessage() ?: 'Could not create customer.',
                ];
            }
        }

        return [
            'imported' => $imported,
            'failed' => $failed,
            'errors' => $errors,
        ];
    }

    /**
     * @return list<list<string|null>>
     */
    protected function readRows(UploadedFile $file): array
    {
        $path = $file->getRealPath();
        if ($path === false || ! is_readable($path)) {
            return [];
        }

        $handle = fopen($path, 'rb');
        if ($handle === false) {
            return [];
        }

        $rows = [];
        try {
            while (($data = fgetcsv($handle)) !== false) {
                $rows[] = $data;
            }
        } finally {
            fclose($handle);
        }

        if ($rows !== [] && isset($rows[0][0]) && is_string($rows[0][0])) {
            $rows[0][0] = preg_replace('/^\xEF\xBB\xBF/', '', $rows[0][0]) ?? $rows[0][0];
        }

        return $rows;
    }

    /**
     * @param  list<string|null>  $headerRow
     * @return array<string, int> key => column index
     */
    protected function mapHeaders(array $headerRow): array
    {
        $aliases = [
            'name' => ['name', 'full_name', 'customer_name', 'fullname'],
            'email' => ['email', 'e_mail', 'email_address'],
            'phone' => ['phone', 'phone_number', 'mobile', 'tel', 'cell'],
            'dob' => ['dob', 'date_of_birth', 'birthdate', 'birth_date'],
        ];

        $map = [];
        foreach ($headerRow as $index => $label) {
            $key = strtolower(trim(preg_replace('/\s+/', ' ', (string) $label)));
            $key = str_replace([' ', '-'], '_', $key);

            foreach ($aliases as $field => $synonyms) {
                if (in_array($key, $synonyms, true)) {
                    $map[$field] = (int) $index;

                    break;
                }
            }
        }

        return $map;
    }

    /**
     * @param  list<string|null>  $line
     */
    protected function cell(array $line, ?int $index): string
    {
        if ($index === null || ! array_key_exists($index, $line)) {
            return '';
        }

        return trim((string) $line[$index]);
    }

    /**
     * @param  list<string|null>  $line
     */
    protected function rowIsEmpty(array $line): bool
    {
        foreach ($line as $cell) {
            if (trim((string) $cell) !== '') {
                return false;
            }
        }

        return true;
    }

    protected function normalizeDate(string $value): string
    {
        $value = trim($value);
        if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $value, $m)) {
            return sprintf('%04d-%02d-%02d', (int) $m[3], (int) $m[1], (int) $m[2]);
        }

        return $value;
    }
}
