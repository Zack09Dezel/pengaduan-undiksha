<x-app-layout>
    <style>
        /* Background & Container Utama */
        .min-h-screen {
            background: radial-gradient(circle at top right, #1E3A8A, #1E40AF), 
                        linear-gradient(135deg, #111827 0%, #1E3A8A 50%, #0A1931 100%) !important;
            background-attachment: fixed;
        }

        /* Glassmorphism Card */
        .glass-card {
            background: rgba(255, 255, 255, 0.05) !important;
            backdrop-filter: blur(15px) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 20px !important;
            color: #F8FAFC !important;
        }

        /* Bubble Komentar & Balasan */
        .comment-bubble {
            background: rgba(255, 255, 255, 0.03) !important;
            border-left: 4px solid #FBBF24 !important; /* Aksen Kuning */
            border-radius: 12px;
        }

        .reply-bubble {
            background: rgba(255, 255, 255, 0.05) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            border-radius: 10px;
        }

        /* Input Glass */
        .form-control-glass {
            background: rgba(255, 255, 255, 0.07) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #FFFFFF !important;
        }

        .form-control-glass:focus {
            background: rgba(255, 255, 255, 0.12) !important;
            border-color: #FBBF24 !important;
            color: white !important;
        }

        /* Button & Text */
        .btn-accent {
            background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%) !important;
            color: #1E3A8A !important;
            font-weight: 700 !important;
            border: none !important;
        }

        .text-soft-blue { color: rgba(248, 250, 252, 0.6); }
        hr { border-top: 1px solid rgba(255, 255, 255, 0.1); opacity: 1; }
    </style>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                {{-- Card Laporan Utama --}}
                <div class="card glass-card mb-4 border-0">
                    <div class="card-body">
                        <h2 class="h4 text-warning fw-bold">{{ $complaint->title }}</h2>
                        <p class="text-soft-blue small">Oleh: {{ $complaint->user->name }} | Status: <span class="badge bg-warning text-dark">{{ $complaint->status }}</span></p>
                        <hr>
                        <p class="text-white opacity-90">{{ $complaint->description }}</p>
                    </div>
                </div>

                {{-- Card Diskusi --}}
                <div class="card glass-card border-0">
                    <div class="card-header bg-transparent border-bottom border-white/10 fw-bold text-white">Diskusi / Balasan</div>
                    <div class="card-body">
                        {{-- Form Komentar Utama --}}
                        <form action="{{ route('comment.store', $complaint->id) }}" method="POST" class="mb-4">
                            @csrf
                            <textarea name="content" class="form-control form-control-glass mb-2" placeholder="Tulis komentar..." required></textarea>
                            <button type="submit" class="btn btn-accent btn-sm px-4">Kirim Komentar</button>
                        </form>

                        <hr>

                        @foreach($complaint->comments as $comment)
                            <div class="mb-4 p-3 comment-bubble">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div>
                                        <strong class="text-warning">{{ $comment->user->name }}</strong>
                                        <small class="text-soft-blue ms-2">{{ $comment->created_at->diffForHumans() }}</small>
                                    </div>
                                    
                                    @if(auth()->user()->role === 'admin')
                                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0 text-decoration-none">Hapus</button>
                                        </form>
                                    @endif
                                </div>

                                <p class="mb-2 text-white">{{ $comment->content }}</p>
                                
                                {{-- Tombol Balas (Mempertahankan Format Asli) --}}
                                <button class="btn btn-sm btn-outline-light py-0" type="button" data-bs-toggle="collapse" data-bs-target="#replyForm{{ $comment->id }}">
                                    Balas
                                </button>

                                {{-- Collapse Form Balasan (Mempertahankan Format Asli) --}}
                                <div class="collapse mt-3" id="replyForm{{ $comment->id }}">
                                    <form action="{{ route('comment.store', $complaint->id) }}" method="POST" class="card card-body glass-card p-3 shadow-sm">
                                        @csrf
                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                        <textarea name="content" class="form-control form-control-glass form-control-sm mb-2" placeholder="Tulis balasan..." required></textarea>
                                        <div class="d-flex justify-content-end">
                                            <button type="submit" class="btn btn-accent btn-sm">Kirim Balasan</button>
                                        </div>
                                    </form>
                                </div>

                                {{-- Daftar Balasan / Replies (Mempertahankan Format Asli) --}}
                                @if($comment->replies->count() > 0)
                                    <div class="ms-5 mt-3 border-start ps-3 border-white/20">
                                        @foreach($comment->replies as $reply)
                                            <div class="mb-2 p-2 reply-bubble shadow-sm">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <strong class="small text-warning">{{ $reply->user->name }}</strong>
                                                        <small style="font-size: 10px;" class="text-soft-blue ms-1">{{ $reply->created_at->diffForHumans() }}</small>
                                                    </div>

                                                    @if(auth()->user()->role === 'admin')
                                                        <form action="{{ route('comments.destroy', $reply->id) }}" method="POST" onsubmit="return confirm('Hapus balasan ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-link text-danger p-0" style="font-size: 11px; text-decoration: none;">Hapus</button>
                                                        </form>
                                                    @endif
                                                </div>
                                                <p class="mb-0 small text-white opacity-75">{{ $reply->content }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>