<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // Honeypot check for basic spam protection
        if ($request->filled('website_url')) {
            return response()->json([
                'message' => 'Permintaan konsultasi berhasil diterima.',
            ], 201);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'contact' => ['required', 'string', 'min:4', 'max:120'],
            'service' => ['required', 'string', 'max:120'],
            'deadline' => ['nullable', 'string', 'max:80'],
            'brief' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'contact.required' => 'Nomor WhatsApp, Telegram, atau email wajib diisi.',
            'service.required' => 'Pilih salah satu layanan yang dibutuhkan.',
            'brief.required' => 'Ceritakan detail tugas atau project Anda.',
            'brief.min' => 'Detail briefing minimal 10 karakter agar kami bisa memberi estimasi yang tepat.',
        ]);

        $consultation = Consultation::create($validated);

        return response()->json([
            'message' => 'Briefing Anda berhasil tersimpan. Tim Rayaji Studio akan segera menghubungi Anda, atau lanjutkan langsung via WhatsApp.',
            'data' => [
                'id' => $consultation->id,
                'name' => $consultation->name,
                'service' => $consultation->service,
                'created_at' => $consultation->created_at?->toIso8601String(),
            ],
        ], 201);
    }
}
