<?php

namespace App\Http\Controllers;

use App\Models\ChatThread;
use App\Models\Job;
use App\Models\Message;
use App\Models\MessageAttachment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $threads = ChatThread::forUser(auth()->id())
            ->with([
                'job',
                'client',
                'freelancer',
                'messages' => function ($query) {
                    $query->latest()->limit(1);
                }
            ])
            ->latest('updated_at')
            ->get();

        return view('chat.index', compact('threads'));
    }

    /**
     * Show the thread.
     */
    public function show(ChatThread $thread)
    {
        $this->authorize('view', $thread);

        // Mark messages as read
        $thread->markAsRead(auth()->id());

        $thread->load(['job.client', 'client', 'freelancer', 'messages.sender', 'messages.attachments']);

        return view('chat.show', compact('thread'));
    }

    /**
     * Store a newly created message in storage.
     */
    public function store(Request $request, ChatThread $thread)
    {
        $this->authorize('view', $thread);

        $request->validate([
            'body' => 'required_without:attachments|nullable|string',
            'attachments.*' => 'nullable|file|max:10240', // 10MB
        ]);

        DB::transaction(function () use ($request, $thread) {
            $message = $thread->messages()->create([
                'sender_id' => auth()->id(),
                'body' => $request->body,
            ]);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('chat_attachments', 'public');
                    $message->attachments()->create([
                        'path' => $path,
                        'original_name' => $file->getClientOriginalName(),
                    ]);
                }
            }

            // Touch the thread to update updated_at for sorting
            $thread->touch();
        });

        return back()->with('success', 'Message sent.');
    }

    /**
     * Start a new thread (or redirect to existing) - usually called by client
     */
    public function create(Job $job, User $freelancer)
    {
        // Only job client can start thread from proposal/job view
        if (auth()->id() !== $job->client_id) {
            abort(403);
        }

        $thread = ChatThread::firstOrCreate(
            [
                'job_id' => $job->id,
                'client_id' => $job->client_id,
                'freelancer_id' => $freelancer->id,
            ],
            ['status' => 'active']
        );

        // Auto transition job state if it's the first chat and job is OPEN
        if ($thread->wasRecentlyCreated && $job->isOpen()) {
            $job->moveToInDiscussion();
        }

        return redirect()->route('inbox.show', $thread);
    }
}
