<?php

namespace App\Http\Controllers;

use App\Models\AccountRequest;
use App\Models\AccountType;
use App\Models\Document;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AccountRequestController extends Controller
{
    public function index(): View
    {
        $requests = auth()->user()->accountRequests()->with('accountType')->latest()->get();

        return view('client.requests.index', compact('requests'));
    }

    public function create(): View
    {
        $accountTypes = AccountType::query()->where('is_active', true)->with('requirements')->orderBy('sort_order')->get();

        return view('client.requests.create', compact('accountTypes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['account_type_id' => ['required', 'integer', 'exists:account_types,id']]);
        $accountType = AccountType::query()->whereKey($data['account_type_id'])->where('is_active', true)->firstOrFail();
        $accountRequest = auth()->user()->accountRequests()->create([
            'account_type_id' => $accountType->id,
            'status' => 'draft',
        ]);

        return redirect()->route('client.requests.show', $accountRequest)->with('success', 'Votre dossier est créé. Ajoutez les pièces requises avant de l’envoyer.');
    }

    public function show(AccountRequest $accountRequest): View
    {
        $this->authorizeRequest($accountRequest);
        $accountRequest->load(['accountType.requirements', 'documents' => fn ($query) => $query->latest()]);
        $documentsByType = $accountRequest->documents->unique('document_type')->keyBy('document_type');

        return view('client.requests.show', compact('accountRequest', 'documentsByType'));
    }

    public function upload(Request $request, AccountRequest $accountRequest): RedirectResponse
    {
        $this->authorizeRequest($accountRequest);
        abort_unless(in_array($accountRequest->status, ['draft', 'requires_correction'], true), 403);

        $allowedTypes = $accountRequest->accountType->requirements()->where('is_required', true)->pluck('document_type')->all();
        $validated = $request->validate([
            'documents' => ['required', 'array'],
            'documents.*' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ], ['documents.*.max' => 'Chaque pièce ne doit pas dépasser 2 Mo.']);

        foreach ($validated['documents'] as $type => $file) {
            if (! $file) {
                continue;
            }
            abort_unless(in_array($type, $allowedTypes, true), 422);

            $path = $file->store("client-documents/{$request->user()->id}/{$accountRequest->id}", 'local');
            if (! $path) {
                return back()->withErrors(['documents' => 'Une pièce n’a pas pu être enregistrée. Réessayez.']);
            }
            Document::query()->create([
                'user_id' => $request->user()->id,
                'account_request_id' => $accountRequest->id,
                'document_type' => $type,
                'disk' => 'local',
                'path' => $path,
                'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
                'mime_type' => $file->getMimeType() ?: 'application/octet-stream',
                'size_bytes' => $file->getSize(),
                'review_status' => 'pending',
            ]);
        }

        return back()->with('success', 'Les pièces ont été ajoutées à votre dossier.');
    }

    public function submit(AccountRequest $accountRequest): RedirectResponse
    {
        $this->authorizeRequest($accountRequest);
        abort_unless(in_array($accountRequest->status, ['draft', 'requires_correction'], true), 403);

        if (auth()->user()->status !== 'approved') {
            return back()->withErrors(['approval' => 'Votre espace doit d’abord être validé par l’équipe. Vous pouvez conserver vos pièces dans ce brouillon et transmettre le dossier après validation.']);
        }

        $accountRequest->load('accountType.requirements');
        $latestDocuments = $accountRequest->documents()->latest()->get()->unique('document_type')->keyBy('document_type');
        $missing = $accountRequest->accountType->requirements
            ->where('is_required', true)
            ->filter(fn ($requirement) => ! $latestDocuments->has($requirement->document_type));

        if ($missing->isNotEmpty()) {
            return back()->withErrors(['documents' => 'Ajoutez toutes les pièces obligatoires avant de transmettre le dossier : '.$missing->pluck('label')->join(', ').'.']);
        }

        $accountRequest->update(['status' => 'pending', 'submitted_at' => now()]);

        return redirect()->route('client.requests.show', $accountRequest)->with('success', 'Votre dossier complet a été transmis pour examen.');
    }

    private function authorizeRequest(AccountRequest $accountRequest): void
    {
        abort_unless($accountRequest->user_id === auth()->id(), 404);
    }
}
