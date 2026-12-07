<?php

namespace App\Http\Controllers;

use App\Models\CareerEvent;
use App\Models\EventRegistration;
use App\Models\SystemNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CareerEventController extends Controller
{
    public function index(Request $request): View
    {
        $isAdminContext = $request->routeIs('admin.*');
        $query = CareerEvent::withCount('registrations');

        if (! $isAdminContext) {
            // Bagi alumni & publik, hanya tampilkan kegiatan yang dipublikasikan dan BELUM melewati jadwal
            $query->published()->active();
        } else {
            // Bagi admin, bisa memantau semua kegiatan atau filter berdasarkan status
            if ($status = $request->string('status')->toString()) {
                if ($status === 'active') {
                    $query->active();
                } elseif ($status === 'upcoming') {
                    $query->upcoming();
                } elseif ($status === 'expired') {
                    $query->expired();
                }
            }
        }

        if ($search = $request->string('search')->toString()) {
            $query->where(function ($builder) use ($search) {
                $builder
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('event_type', 'like', "%{$search}%");
            });
        }

        if ($type = $request->string('event_type')->toString()) {
            $query->where('event_type', $type);
        }

        $careerEvents = $query->orderBy('start_at')->paginate(10)->withQueryString();

        return view('career-events.index', [
            'careerEvents' => $careerEvents,
            'isAdminContext' => $isAdminContext,
            'expiredCount' => $isAdminContext ? CareerEvent::expired()->count() : 0,
        ]);
    }

    public function create(): View
    {
        return view('career-events.form', [
            'careerEvent' => new CareerEvent(),
            'action' => route('admin.events.store'),
            'method' => 'POST',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['created_by'] = $request->user()->id;

        $careerEvent = CareerEvent::create($validated);

        SystemNotification::create([
            'title' => 'Kegiatan karier baru',
            'message' => "{$careerEvent->title} akan berlangsung di {$careerEvent->location}.",
            'type' => 'event',
            'published_at' => now(),
        ]);

        return redirect()->route('admin.events.index')->with('status', 'Kegiatan berhasil ditambahkan.');
    }

    public function show(CareerEvent $careerEvent): View
    {
        abort_if(! $careerEvent->is_published && ! request()->user()?->isAdmin(), 404);

        $registration = auth()->check()
            ? EventRegistration::where('career_event_id', $careerEvent->id)->where('user_id', auth()->id())->first()
            : null;

        return view('career-events.show', compact('careerEvent', 'registration'));
    }

    public function edit(CareerEvent $careerEvent): View
    {
        return view('career-events.form', [
            'careerEvent' => $careerEvent,
            'action' => route('admin.events.update', $careerEvent),
            'method' => 'PUT',
        ]);
    }

    public function update(Request $request, CareerEvent $careerEvent): RedirectResponse
    {
        $careerEvent->update($this->validateData($request));

        return redirect()->route('admin.events.index')->with('status', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(CareerEvent $careerEvent): RedirectResponse
    {
        $careerEvent->delete();

        return redirect()->route('admin.events.index')->with('status', 'Kegiatan berhasil dihapus.');
    }

    public function purgeExpired(): RedirectResponse
    {
        $count = CareerEvent::expired()->count();
        CareerEvent::expired()->delete();

        return redirect()->route('admin.events.index')
            ->with('status', "Berhasil menghapus {$count} kegiatan yang telah melewati batas jadwal.");
    }

    public function register(CareerEvent $careerEvent): RedirectResponse
    {
        abort_if(! $careerEvent->is_published && ! request()->user()?->isAdmin(), 404);

        if ($careerEvent->isExpired()) {
            return redirect()->route('events.index')
                ->with('error', 'Pendaftaran gagal: Kegiatan ini telah melewati jadwal yang ditentukan dan telah berakhir.');
        }

        $user = request()->user();

        $registered = DB::transaction(function () use ($careerEvent, $user) {
            $event = CareerEvent::whereKey($careerEvent->id)->lockForUpdate()->firstOrFail();

            $existing = EventRegistration::where('career_event_id', $event->id)
                ->where('user_id', $user->id)
                ->first();

            if ($existing) {
                return true;
            }

            if ($event->quota !== null && $event->registrations()->count() >= $event->quota) {
                return false;
            }

            EventRegistration::create([
                'career_event_id' => $event->id,
                'user_id' => $user->id,
                'registered_at' => now(),
                'status' => 'registered',
            ]);

            return true;
        });

        if (! $registered) {
            return redirect()->route('events.show', $careerEvent)
                ->with('error', 'Pendaftaran gagal: Kuota peserta untuk kegiatan ini sudah penuh.');
        }

        return redirect()->route('events.show', $careerEvent)->with('status', 'Pendaftaran kegiatan berhasil.');
    }

    protected function validateData(Request $request): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_type' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'start_at' => ['required', 'date'],
            'end_at' => ['required', 'date', 'after_or_equal:start_at'],
            'quota' => ['nullable', 'integer', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
            'description' => ['required', 'string'],
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        return $validated;
    }
}
