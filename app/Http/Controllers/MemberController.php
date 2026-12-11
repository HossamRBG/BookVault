<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        // Build the member list first, then add the search only when it is not empty.
        $memberQuery = Member::query();

        if ($search !== '') {
            // Search name OR email OR phone, while keeping the OR conditions together.
            $memberQuery->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $members = $memberQuery->withCount(['activeLoans'])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('members.index', [
            'members' => $members,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('members.create', ['member' => new Member()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $memberData = $this->validatedData($request);
        $memberData['joined_at'] = today();

        Member::create($memberData);

        return redirect()->route('members.index')->with('status', 'Member profile created.');
    }

    public function edit(Member $member): View
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $member->update($this->validatedData($request, $member));

        return redirect()->route('members.index')->with('status', 'Member profile updated.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        // Do not erase a member who appears in the loan history.
        if ($member->loans()->exists()) {
            return back()->withErrors(['member' => 'This member has loan history, so the profile cannot be deleted.']);
        }

        try {
            $member->delete();
        } catch (QueryException) {
            return back()->withErrors(['member' => 'This member is linked to a loan and cannot be deleted.']);
        }

        return redirect()->route('members.index')->with('status', 'Member profile deleted.');
    }

    private function validatedData(Request $request, ?Member $member = null): array
    {
        // Validate form data before creating or changing a member record.
        return $request->validate([
            'name' => ['required', 'string', 'max:140'],
            'email' => ['required', 'email', 'max:180', Rule::unique('members', 'email')->ignore($member?->id)],
            'phone' => ['nullable', 'string', 'max:32'],
            'address' => ['nullable', 'string', 'max:1000'],
        ]);
    }
}