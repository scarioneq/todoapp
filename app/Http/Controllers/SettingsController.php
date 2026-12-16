<?php

namespace App\Http\Controllers;

use App\Http\Requests\Settings\ImportBackupRequest;
use App\Http\Requests\Settings\UpdateSettingsRequest;
use App\Services\BackupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(private BackupService $backup) {}

    public function editGeneral(): View
    {
        return view('settings.general');
    }

    public function updateGeneral(UpdateSettingsRequest $request): RedirectResponse
    {
        $request->user()->update($request->validated());

        return back()->with('success', 'Настройки сохранены.');
    }

    public function updateTheme(Request $request): JsonResponse
    {
        $request->validate([
            'theme' => ['required', 'string', 'in:light,dark'],
        ]);

        $request->user()->update(['theme' => $request->input('theme')]);

        return response()->json(['ok' => true]);
    }

    public function export(Request $request): Response
    {
        $content = json_encode(
            $this->backup->export($request->user()),
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE,
        );

        return response($content, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="todoapp-backup.json"',
        ]);
    }

    public function import(ImportBackupRequest $request): RedirectResponse
    {
        $decoded = json_decode($request->file('backup')->get(), true);

        if (! is_array($decoded)) {
            throw ValidationException::withMessages([
                'backup' => 'Не удалось прочитать файл. Это точно резервная копия JSON?',
            ]);
        }

        $this->backup->import($request->user(), $decoded);

        return back()->with('success', 'Резервная копия загружена.');
    }
}
