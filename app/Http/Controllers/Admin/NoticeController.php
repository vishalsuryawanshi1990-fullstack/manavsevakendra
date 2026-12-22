<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BodyMember;
use App\Models\Member;
use App\Models\Notice;
use App\Services\ErpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NoticeController extends Controller
{
    public function index(): View
    {
        return view('admin.notices.index', ['notices' => Notice::query()->latest()->paginate(20)]);
    }

    public function create(): View
    {
        return view('admin.notices.form', [
            'notice' => new Notice(['audience' => 'active_members', 'show_on_website' => true, 'send_email' => true]),
            'audienceCounts' => $this->audienceCounts(),
        ]);
    }

    public function store(Request $request, ErpService $erp): RedirectResponse
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:10000',
            'link' => 'nullable|url|max:500',
            'audience' => ['required', Rule::in(array_keys(Notice::AUDIENCES))],
        ]);
        $data['show_on_website'] = $request->boolean('show_on_website');
        $data['send_email'] = $request->boolean('send_email') && $data['audience'] !== 'public_only';
        $data['created_by'] = $request->user()->id;

        $notice = Notice::query()->create($data);

        if ($notice->send_email) {
            $this->sendEmails($notice, $erp);
        }

        $msg = $notice->send_email
            ? __('सूचना प्रसिद्ध — :sent जणांना ई-मेल पाठवला, :failed अयशस्वी.', ['sent' => $notice->email_sent_count, 'failed' => $notice->email_failed_count])
            : __('सूचना प्रसिद्ध झाली.');

        return redirect()->route('admin.notices.show', $notice)->with('status', $msg);
    }

    /** Shows the notice with a one-click WhatsApp message link per recipient. */
    public function show(Notice $notice): View
    {
        $text = $notice->title."\n\n".$notice->body.($notice->link ? "\n\n".$notice->link : '')."\n\n— मानव सेवा केंद्र";

        $recipients = $this->recipients($notice->audience)
            ->filter(fn ($r) => $r['whatsapp'])
            ->map(fn ($r) => $r + ['wa_link' => 'https://wa.me/'.$r['whatsapp'].'?text='.rawurlencode($text)]);

        return view('admin.notices.show', compact('notice', 'recipients', 'text'));
    }

    public function resend(Notice $notice, ErpService $erp): RedirectResponse
    {
        abort_if($notice->audience === 'public_only', 422);
        $notice->forceFill(['send_email' => true, 'email_sent_count' => 0, 'email_failed_count' => 0])->save();
        $this->sendEmails($notice, $erp);

        return back()->with('status', __('ई-मेल पुन्हा पाठवले — :sent यशस्वी, :failed अयशस्वी.', ['sent' => $notice->email_sent_count, 'failed' => $notice->email_failed_count]));
    }

    public function destroy(Notice $notice): RedirectResponse
    {
        $notice->delete();

        return redirect()->route('admin.notices.index')->with('status', __('सूचना हटवली.'));
    }

    private function sendEmails(Notice $notice, ErpService $erp): void
    {
        $sent = $failed = 0;

        foreach ($this->recipients($notice->audience)->pluck('email')->filter()->unique() as $email) {
            $erp->mail($email, $notice->title, $notice->body, $notice->link) ? $sent++ : $failed++;
        }

        $notice->forceFill(['sent_at' => now(), 'email_sent_count' => $sent, 'email_failed_count' => $failed])->save();
    }

    /** @return Collection<int, array{name:string, email:?string, whatsapp:?string}> */
    private function recipients(string $audience): Collection
    {
        if ($audience === 'public_only') {
            return collect();
        }

        if ($audience === 'body_members') {
            return BodyMember::query()->with('member')->where('is_active', true)->get()->map(fn (BodyMember $b) => [
                'name' => $b->name.' ('.$b->designation.')',
                'email' => $b->email ?: $b->member?->email,
                'whatsapp' => $b->member?->whatsappNumber() ?? (new Member(['mobile' => $b->mobile]))->whatsappNumber(),
            ]);
        }

        return Member::query()
            ->when($audience === 'active_members', fn ($q) => $q->where('status', 'active'))
            ->orderBy('full_name')->get()
            ->map(fn (Member $m) => [
                'name' => $m->full_name,
                'email' => $m->notify_email ? $m->email : null,
                'whatsapp' => $m->notify_whatsapp ? $m->whatsappNumber() : null,
            ]);
    }

    private function audienceCounts(): array
    {
        return collect(array_keys(Notice::AUDIENCES))->mapWithKeys(fn ($a) => [$a => $this->recipients($a)->count()])->all();
    }
}
