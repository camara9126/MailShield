<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EmailAnalysis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalysisController extends Controller
{
    public function index(Request $request)
    {
        $analyses = EmailAnalysis::where('user_id', $request->user()->id)
            ->with('signals')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'analyses' => $analyses,
        ]);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'sender' => ['nullable', 'string', 'max:255'],
            'sender_name' => ['nullable', 'string', 'max:255'],
            'subject' => ['nullable', 'string', 'max:500'],

            'score' => ['required', 'integer', 'min:0', 'max:100'],

            'level' => [
                'required',
                'string',
                'in:low,medium,high,critical'
            ],

            'signals' => ['nullable', 'array'],

            'signals.*.category' => [
                'required',
                'string',
                'max:50'
            ],

            'signals.*.points' => [
                'required',
                'integer',
                'min:0'
            ],

            'signals.*.message' => [
                'required',
                'string',
                'max:1000'
            ],
        ]);

        $user = $request->user();

        $result = DB::transaction(function () use ($user, $validated) {

            // Verrouiller l'utilisateur pour éviter
            // les dépassements lors de requêtes simultanées.
            DB::table('users')
                ->where('id', $user->id)
                ->lockForUpdate()
                ->first();

            // Récupérer le dernier abonnement.
            $now = now();
            $subscription = $user->subscriptions()
                ->where('status', 'active')
                ->where(function ($query) use ($now) {
                    $query->whereNull('starts_at')
                        ->orWhere('starts_at', '<=', $now);
                })
                ->where(function ($query) use ($now) {
                    $query->whereNull('ends_at')
                        ->orWhere('ends_at', '>=', $now);
                })
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (!$subscription) {
                return [
                    'blocked' => true,
                    'status' => 403,
                    'message' => "Aucun abonnement associé à votre compte."
                ];
            }


            // Vérifier le Premium.
            if ($subscription->plan === 'premium') {

                if (
                    $subscription->status !== 'active'
                ) {
                    return [
                        'blocked' => true,
                        'status' => 403,
                        'message' => "Votre abonnement Premium n'est pas encore actif ou a expiré."
                    ];
                }

            }

            // Vérifier le plan Free.
            elseif ($subscription->plan === 'free') {

                if (
                    $subscription->status !== 'active'
                ) {
                    return [
                        'blocked' => true,
                        'status' => 403,
                        'message' => "Votre accès Free n'est pas actif."
                    ];
                }

                $dailyLimit = 3;

                $analysesToday = EmailAnalysis::where(
                    'user_id',
                    $user->id
                )
                    ->whereBetween('created_at', [
                        $now->copy()->startOfDay(),
                        $now->copy()->endOfDay()
                    ])
                    ->count();

                if ($analysesToday >= $dailyLimit) {

                    return [
                        'blocked' => true,
                        'status' => 429,
                        'message' => "Vous avez atteint la limite quotidienne de 3 analyses du plan Free.",
                        'limit' => $dailyLimit,
                        'used' => $analysesToday,
                        'remaining' => 0
                    ];

                }

            }

            // Refuser les formules non prises en charge.
            else {

                return [
                    'blocked' => true,
                    'status' => 403,
                    'message' => "Votre formule MailShield n'est pas reconnue."
                ];

            }

            // Enregistrer l'analyse.
            $analysis = EmailAnalysis::create([
                'user_id' => $user->id,
                'sender' => $validated['sender'] ?? null,
                'sender_name' => $validated['sender_name'] ?? null,
                'subject' => $validated['subject'] ?? null,
                'risk_score' => $validated['score'],
                'risk_level' => $validated['level'],
            ]);

            // Enregistrer les signaux.
            foreach ($validated['signals'] ?? [] as $signal) {

                $analysis->signals()->create([
                    'category' => $signal['category'],
                    'points' => $signal['points'],
                    'message' => $signal['message'],
                ]);

            }

            return [
                'blocked' => false,
                'analysis' => $analysis->load('signals')
            ];

        });

        // Retourner le refus éventuel.
        if ($result['blocked']) {

            return response()->json([
                'success' => false,
                'message' => $result['message'],
                'limit' => $result['limit'] ?? null,
                'used' => $result['used'] ?? null,
                'remaining' => $result['remaining'] ?? null,
            ], $result['status']);

        }

        return response()->json([
            'success' => true,
            'message' => 'Analyse enregistrée avec succès.',
            'analysis' => $result['analysis'],
        ], 201);
    }


    public function show(Request $request, EmailAnalysis $analysis)
    {
        if ($analysis->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Analyse non autorisée.',
            ], 403);
        }

        $analysis->load('signals');

        return response()->json([
            'success' => true,
            'analysis' => $analysis,
        ]);
    }


    public function destroy(Request $request, EmailAnalysis $analysis)
    {
        if ($analysis->user_id !== $request->user()->id) {
            return response()->json([
                'success' => false,
                'message' => 'Analyse non autorisée.',
            ], 403);
        }

        $analysis->delete();

        return redirect()->route('history')->with('success', 'Analyse supprimée avec succès.');
    }
}