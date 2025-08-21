<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Notifications\TicketRegisteredNotification;
use App\Models\Post;
use App\Models\User;
use PhpOffice\PhpWord\PhpWord;

class EventController extends Controller {
    public function index() {
        $user = auth()->guard()->user();
        $today = now()->startOfDay();

        $futureInactiveEvents = Event::where('event_date', '>=', $today)
            ->where('is_active', false)
            ->orderBy('event_date')
            ->get();

        $futureActiveEvents = Event::where('event_date', '>=', $today)
            ->where('is_active', true)
            ->orderBy('event_date')
            ->get();

        $pastEvents = Event::where('event_date', '<', $today)
            ->orderByDesc('event_date')
            ->get();

        $futureActiveEvents->each(function ($event) use ($user) {
            $event->is_registered = $user ? $event->users()->where('user_id', $user->id)->exists() : false;
            $event->can_register = $this->canRegister($event);
        });

        return view('events.index', [
            'futureInactiveEvents' => $futureInactiveEvents,
            'futureActiveEvents' => $futureActiveEvents,
            'pastEvents' => $pastEvents,
        ]);
    }

    private function canRegister(Event $event) {
        $user = auth()->guard()->user();

        if (!$user) {
            return false;
        }
        
        if ($event->users()->where('user_id', $user->id)->exists()) {
            return false;
        }

        $missedPreviousEvent = $user->events()
            ->where('event_date', '<', $event->event_date)
            ->wherePivot('present', false)
            ->orderByDesc('event_date')
            ->first();

        if ($missedPreviousEvent) {
            return false;
        }

        return true;
    }

    public function create() {
        return view('events.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'event_date' => 'required|date',
            'ticket_quantity' => 'nullable|integer|min:1',
            'location' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'is_active' => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('events', 'public');
            $validated['image_path'] = $path;
        }

        Event::create($validated);

        return redirect()->route('events.index')->with('success', 'Evento criado com sucesso!');
    }

    public function show(Event $event) {
        return view('events.show', compact('event'));
    }

    public function edit(Event $event) {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'event_date' => 'required|date',
            'ticket_quantity' => 'nullable|integer',
            'location' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
            'is_active' => 'required|boolean',
        ]);

        $validated['ticket_quantity'] = $request->has('ticket_quantity') ? $request->input('ticket_quantity') : null;

        if ($request->hasFile('image')) {
            if ($event->image_path && Storage::disk('public')->exists($event->image_path)) {
                Storage::disk('public')->delete($event->image_path);
            }
            $path = $request->file('image')->store('events', 'public');
            $validated['image_path'] = $path;
        }

        $event->update($validated);

        return redirect()->route('events.index')->with('success', 'Evento atualizado com sucesso!');
    }

    public function destroy(Event $event) {
        $event->delete();

        return redirect()->route('events.index')->with('success', 'Evento excluído com sucesso!');
    }

    public function register(Request $request, Event $event) {
        $user = auth()->guard()->user();

        if ($event->users()->where('user_id', $user->id)->exists()) {
            return redirect()->route('events.index')->with('error', 'Você já está registrado para este evento.');
        }

        if ($event->ticket_quantity <= 0) {
            return redirect()->route('events.index')->with('error', 'Ingressos esgotados.');
        }

        $ticketCode = Str::uuid();

        $event->users()->attach($user->id, [
            'ticket_code' => $ticketCode,
            'registered_at' => now(),
        ]);

        $event->decrement('ticket_quantity');

        $ticketString = substr($ticketCode->toString(), 0, 6);

        $user->notify(new TicketRegisteredNotification($event, $ticketString));

        return redirect()->back()->with('success', 'Reserva realizada com sucesso! O código do ingresso foi enviado para seu e-mail.');
    }

    public function repost(Request $request, Event $event) {
        $request->validate([
            'content' => 'nullable|string|max:1000',
        ]);

        $post = Post::create([
            'user_id' => auth()->id(),
            'content' => $request->input('content'),
            'event_id' => $event->id,
        ]);

        return redirect()->back()->with('success', 'Evento compartilhado com sucesso!');
    }

    public function participants(Event $event) {
        $participants = $event->users()
            ->get()
            ->sortBy('name')
            ->map(function ($user) {
                $uuid = $user->pivot->ticket_code;
                $ticketString = substr($uuid, 0, 6);
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'cpf' => $user->cpf,
                    'present' => (bool) $user->pivot->present,
                    'ticket' => $ticketString,
                ];
            })
            ->values();
        return response()->json([
            'is_active' => $event->is_active,
            'participants' => $participants
        ]);
    }

    public function togglePresence(Request $request, Event $event) {
        $userId = $request->input('user_id');
        $user = User::findOrFail($userId);

        $exists = $user->events()->where('event_id', $event->id)->exists();

        if (!$exists) {
            return response()->json(['status' => 'error', 'message' => 'Usuário não inscrito no evento'], 404);
        }

        $currentPresence = $user->events()
            ->where('event_id', $event->id)
            ->first()
            ->pivot
            ->present;

        $newPresence = !$currentPresence;

        $user->events()->updateExistingPivot($event->id, [
            'present' => $newPresence
        ]);

        return response()->json(['status' => 'success', 'present' => $newPresence]);
    }

    public function usersReport(Event $event) {
        $users = $event->users()
            ->get()
            ->sortBy('name')
            ->map(function ($user) {
                $uuid = $user->pivot->ticket_code;
                $ticketString = substr($uuid, 0, 6);
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'cpf' => $user->cpf,
                    'present' => (bool) $user->pivot->present,
                    'ticket' => $ticketString,
                ];
            });

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText(
            'Relatório de Participantes',
            ['bold' => true, 'size' => 16],
            ['alignment' => \PhpOffice\PhpWord\SimpleType\Jc::CENTER]
        );

        $section->addTextBreak(1);

        $table = $section->addTable([
            'borderSize' => 6,
            'borderColor' => '999999',
            'cellMargin' => 50,
        ]);

        $table->addRow();
        $table->addCell(2000)->addText('Nome');
        $table->addCell(2500)->addText('Email');
        $table->addCell(2000)->addText('Telefone');
        $table->addCell(2000)->addText('CPF/CNPJ');

        foreach ($users as $user) {
            $table->addRow();
            $table->addCell(2000)->addText($user['name']);
            $table->addCell(2500)->addText($user['email']);
            $table->addCell(2000)->addText($user['phone'] ?? '-');
            $table->addCell(2000)->addText($user['cpf'] ?? $user['cnpj'] ?? '-');
        }

        $fileName = 'participantes_evento_' . $event->id . '.docx';
        $tempFile = tempnam(sys_get_temp_dir(), 'word');
        $phpWord->save($tempFile, 'Word2007');

        return response()->download($tempFile, $fileName)->deleteFileAfterSend(true);
    }
}
