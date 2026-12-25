<?php

namespace App\Http\Controllers;

use App\Models\ReplyClip;
use Illuminate\Http\Request;

class ReplyClipController extends Controller
{
    /**
     * Snippets seeded the first time the desk clipboard is opened, so the
     * shared clipboard is not empty for the support team on day one.
     */
    private const DEFAULTS = [
        ['shortcut' => '/hi', 'text' => 'Hi there! Thanks for reaching out to Circle Videos support. How can I help you today?'],
        ['shortcut' => '/thanks', 'text' => 'Thanks for your patience — happy to help with anything else you need.'],
        ['shortcut' => '/payout', 'text' => 'Payouts are reviewed and released within 24-48 hours after your withdrawal request is confirmed.'],
    ];

    public function index(Request $request)
    {
        $this->guardSupport();

        $this->seedDefaults();

        return $this->respond();
    }

    public function store(Request $request)
    {
        $this->guardSupport();

        $data = $this->validated($request);

        // A shortcut is unique; saving an existing one updates its text.
        $existing = $this->findByShortcut($data['shortcut'])->first();

        if ($existing) {
            $existing->update($data);
        } else {
            ReplyClip::create($data);
        }

        return $this->respond();
    }

    public function update(Request $request, ReplyClip $clip)
    {
        $this->guardSupport();

        $data = $this->validated($request);

        // If the shortcut was renamed onto another existing one, the other row
        // is absorbed into this one.
        $this->findByShortcut($data['shortcut'])
            ->where('id', '!=', $clip->id)
            ->get()
            ->each->delete();

        $clip->update($data);

        return $this->respond();
    }

    public function destroy(Request $request, ReplyClip $clip)
    {
        $this->guardSupport();

        $clip->delete();

        return $this->respond();
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'shortcut' => ['required', 'string', 'max:40', 'regex:/^\S+$/'],
            'text' => ['required', 'string', 'max:5000'],
        ]);
    }

    private function findByShortcut(string $shortcut)
    {
        return ReplyClip::query()->whereRaw('lower(shortcut) = ?', [strtolower($shortcut)]);
    }

    private function seedDefaults(): void
    {
        if (ReplyClip::query()->exists()) {
            return;
        }

        foreach (self::DEFAULTS as $clip) {
            ReplyClip::create($clip);
        }
    }

    private function respond()
    {
        $clips = ReplyClip::query()->orderBy('shortcut')->get()->map(function (ReplyClip $clip) {
            return [
                'id' => $clip->id,
                'shortcut' => $clip->shortcut,
                'text' => $clip->text,
            ];
        })->values();

        return response()->json(['clips' => $clips]);
    }

    /**
     * The shared clipboard belongs to the support desk only: admins,
     * superadmins and customer-care agents.
     */
    private function guardSupport(): void
    {
        $email = optional(auth()->user())->email;

        $allowed = $email && (
            in_array($email, config('app.admins', []), true) ||
            in_array($email, config('app.superadmins', []), true) ||
            in_array($email, config('app.customer-cares', []), true)
        );

        abort_unless($allowed, 403);
    }
}
