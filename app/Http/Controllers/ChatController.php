<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChatMessageRequest;
use App\Models\Conversation;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function index(Request $r)
    {
        $conversations = Conversation::forUser($r->user())
            ->with(['store', 'buyer', 'seller', 'latestMessage'])
            ->latest('updated_at')
            ->get();

        $active = $r->filled('c')
            ? $conversations->firstWhere('id', (int) $r->query('c'))
            : $conversations->first();
        abort_if($r->filled('c') && ! $active, 404);

        if ($active) {
            $this->authorize('view', $active);
            $active->load(['messages.user']);
        }

        return view('chat.index', compact('conversations', 'active'));
    }

    public function withStore(ChatMessageRequest $r, Store $store)
    {
        abort_unless($r->user()->role === 'customer', 403, 'Hanya pembeli yang bisa memulai chat toko.');
        abort_unless($store->status === 'approved', 403, 'Toko belum terverifikasi.');

        $conversation = Conversation::firstOrCreate([
            'buyer_id' => $r->user()->id,
            'seller_id' => $store->user_id,
            'store_id' => $store->id,
            'is_support' => false,
        ]);

        $this->addMessage($r->user(), $conversation, $r->validated('body'));
        $this->notifyRecipient($r->user(), $conversation, 'Pesan baru dari ' . $r->user()->name . ' mengenai toko ' . $store->name . '.');

        return redirect()->route('chat', ['c' => $conversation->id])->with('ok', 'Percakapan dengan toko dimulai.');
    }

    public function withAdmin(ChatMessageRequest $r)
    {
        abort_if($r->user()->isAdmin(), 403, 'Admin tidak perlu membuka chat bantuan untuk diri sendiri.');

        $conversation = Conversation::firstOrCreate([
            'buyer_id' => $r->user()->id,
            'is_support' => true,
        ], ['status' => 'open']);

        $this->addMessage($r->user(), $conversation, $r->validated('body'));
        $this->notifyRecipient($r->user(), $conversation, 'Pesan bantuan baru dari ' . $r->user()->name . '.');

        return redirect()->route('chat', ['c' => $conversation->id])->with('ok', 'Percakapan bantuan dimulai.');
    }

    public function send(ChatMessageRequest $r, Conversation $conversation)
    {
        $this->authorize('send', $conversation);
        $this->addMessage($r->user(), $conversation, $r->validated('body'));
        $this->notifyRecipient($r->user(), $conversation, 'Pesan baru dari ' . $r->user()->name . ': ' . Str::limit($r->validated('body'), 100));

        return redirect()->route('chat', ['c' => $conversation->id]);
    }

    public function poll(Request $r, Conversation $conversation)
    {
        $this->authorize('view', $conversation);
        $after = max(0, (int) $r->query('after', 0));

        $messages = $conversation->messages()
            ->with('user')
            ->where('id', '>', $after)
            ->orderBy('id')
            ->get();

        foreach ($messages as $message) {
            if ($message->user_id !== $r->user()->id) $message->update(['is_read' => true]);
        }

        return response()->json([
            'messages' => $messages->map(fn ($m) => [
                'id' => $m->id,
                'body' => $m->body,
                'mine' => $m->user_id === $r->user()->id,
                'name' => $m->user?->name ?? 'Pengguna',
                'time' => $m->created_at->format('H:i'),
            ]),
            'last_id' => $messages->max('id') ?: $after,
        ]);
    }

    public function close(Request $r, Conversation $conversation)
    {
        $this->authorize('close', $conversation);
        $conversation->update(['status' => 'closed']);
        return back()->with('ok', 'Percakapan ditutup.');
    }

    private function addMessage($user, Conversation $conversation, string $body): void
    {
        $conversation->messages()->create(['user_id' => $user->id, 'body' => $body]);
        $conversation->touch();
    }

    private function notifyRecipient($user, Conversation $conversation, string $body): void
    {
        $link = route('chat', ['c' => $conversation->id]);
        $title = $conversation->is_support ? 'Pesan bantuan baru' : 'Pesan baru';

        if ($conversation->is_support) {
            if ($user->isAdmin()) {
                notify_user($conversation->buyer_id, $title, $body, 'chat', $link);
            } else {
                notify_role('admin', $title, $body, 'chat', $link);
            }
            return;
        }

        $recipient = ($user->isSeller() && $conversation->seller_id === $user->id)
            ? $conversation->buyer_id
            : $conversation->seller_id;

        if ($recipient && $recipient !== $user->id) {
            notify_user($recipient, $title, $body, 'chat', $link);
        }
    }
}
