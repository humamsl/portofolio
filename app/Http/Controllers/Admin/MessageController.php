<?php

namespace App\Http\Controllers\Admin;

use App\Enums\MessageStatus;
use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $status = MessageStatus::tryFrom($request->string('status')->toString());
        $search = trim($request->string('q')->limit(100, '')->toString());

        $messages = ContactMessage::query()
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $q->where(fn ($q) => $q->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('message', 'like', $like));
            })
            ->latest()->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.messages.index', compact('messages', 'status', 'search'));
    }

    public function show(ContactMessage $message): View
    {
        if ($message->status === MessageStatus::Unread) {
            $message->setStatus(MessageStatus::Read);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function update(Request $request, ContactMessage $message): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::enum(MessageStatus::class)]]);
        $message->setStatus(MessageStatus::from($data['status']));

        return redirect()->route('admin.messages.index')->with('success', 'Status pesan diubah menjadi "'.$message->status->label().'".');
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
