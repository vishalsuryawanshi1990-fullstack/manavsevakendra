<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

trait HandlesUploads
{
    /** Stores an uploaded image under the public disk, replacing (and deleting) the previous one. */
    protected function storeUpload(Request $request, string $field, string $dir, ?string $previous = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $previous;
        }

        if ($previous) {
            Storage::disk('public')->delete($previous);
        }

        return $request->file($field)->store($dir, 'public');
    }

    /** Streams rows as a UTF-8 CSV that opens correctly (with Devanagari) in Excel. */
    protected function csv(string $filename, array $header, iterable $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $header);
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
