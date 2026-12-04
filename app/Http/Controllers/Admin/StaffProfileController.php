<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Leave;
use App\Models\User;
use App\Support\WorkingDays;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StaffProfileController extends Controller
{
    private const MAX_LEAVE_DAYS = 90;

    public function show(Request $request, User $user): View
    {
        $this->authorizeAccess($request, $user);

        $leaves = Leave::where('user_id', $user->id)->orderBy('starts_on')->get();
        $yearStart = now()->startOfYear();
        $yearEnd = now()->endOfYear();

        return view('admin.staff.show', [
            'member' => $user,
            'taken' => collect(['annual', 'sick'])->mapWithKeys(fn (string $type) => [
                $type => WorkingDays::onLeave($leaves->where('type', $type), $yearStart, $yearEnd),
            ]),
            'upcoming' => $leaves->filter(fn (Leave $leave) => $leave->ends_on->gte(today())),
        ]);
    }

    public function storeLeave(Request $request, User $user): RedirectResponse
    {
        $this->authorizeAccess($request, $user);

        $data = $request->validate([
            'type' => ['required', 'in:annual,sick'],
            'starts_on' => ['required', 'date_format:Y-m-d', 'after:-1 year', 'before:+2 years'],
            'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on', 'before:+2 years'],
        ]);

        if (now()->parse($data['starts_on'])->diffInDays($data['ends_on']) >= self::MAX_LEAVE_DAYS) {
            throw ValidationException::withMessages(['ends_on' => 'A single leave may not exceed '.self::MAX_LEAVE_DAYS.' days.']);
        }

        $overlaps = Leave::where('user_id', $user->id)
            ->whereDate('starts_on', '<=', $data['ends_on'])
            ->whereDate('ends_on', '>=', $data['starts_on'])
            ->exists();

        if ($overlaps) {
            throw ValidationException::withMessages(['starts_on' => 'Leave is already recorded for some of these dates.']);
        }

        Leave::create([...$data, 'user_id' => $user->id]);

        return back()->with('success', 'Leave added.');
    }

    public function destroyLeave(Request $request, Leave $leave): RedirectResponse
    {
        // Staff may withdraw their own future leave; past records are corrected by an admin.
        abort_unless($request->user()->isAdmin() || ($leave->user_id === $request->user()->id && $leave->starts_on->isFuture()), 403);

        $leave->delete();

        return back()->with('success', 'Leave removed.');
    }

    public function storePhoto(Request $request, User $user): RedirectResponse
    {
        $this->authorizeAccess($request, $user);

        $request->validate([
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048', 'dimensions:max_width=4000,max_height=4000'],
        ]);

        // Re-encoding drops metadata (such as GPS position) and anything hidden in the file.
        $source = @imagecreatefromstring((string) $request->file('photo')->get());

        if ($source === false) {
            throw ValidationException::withMessages(['photo' => 'That file is not a readable image.']);
        }

        $width = imagesx($source);
        $height = imagesy($source);
        $side = min($width, $height);
        $target = imagecreatetruecolor(400, 400);
        imagefill($target, 0, 0, imagecolorallocate($target, 255, 255, 255));
        imagecopyresampled($target, $source, 0, 0, intdiv($width - $side, 2), intdiv($height - $side, 2), 400, 400, $side, $side);

        ob_start();
        imagejpeg($target, null, 85);
        $jpeg = (string) ob_get_clean();

        $path = "photos/{$user->agency_id}/".Str::random(40).'.jpg';
        Storage::disk('local')->put($path, $jpeg);

        if ($user->photo_path) {
            Storage::disk('local')->delete($user->photo_path);
        }

        $user->forceFill(['photo_path' => $path])->save();

        return back()->with('success', 'Photo updated.');
    }

    public function photo(User $user): StreamedResponse
    {
        abort_unless($user->photo_path && Storage::disk('local')->exists($user->photo_path), 404);

        return Storage::disk('local')->response($user->photo_path, 'photo.jpg', ['Content-Type' => 'image/jpeg']);
    }

    private function authorizeAccess(Request $request, User $member): void
    {
        abort_unless($request->user()->isAdmin() || $request->user()->is($member), 403);
    }
}
