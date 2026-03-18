@extends('layouts.app')

@section('title', 'Detalii Activitate')

@section('content')
<div class="py-4">
    <h2 style="color: var(--accent); font-weight: 800; font-size: 2rem; margin-bottom: 1.5rem;">Detalii Activitate</h2>

    <div class="modern-card" style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 24px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        <div class="mb-4">
            <h5 style="font-size: 1.8rem; color: #ffffff; font-weight: 700; margin-bottom: 0.5rem;">{{ $task->nume }}</h5>
            
            @php
                $color = match($task->stare) {
                    'În curs' => '#60a5fa',
                    'Finalizată' => '#10b981',
                    'Anulată' => '#fb7185',
                    default => '#94a3b8'
                };
            @endphp
            <span style="color: {{ $color }}; background: {{ $color }}20; border: 1px solid {{ $color }}50; padding: 6px 16px; border-radius: 50px; font-size: 0.85rem; font-weight: 700; text-transform: uppercase;">
                Stare: {{ $task->stare }}
            </span>
        </div>

        <div style="color: var(--text-gray); font-size: 1.1rem; line-height: 1.6; margin-bottom: 2rem; border-left: 4px solid var(--border); padding-left: 20px;">
            {{ $task->descriere }}
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <p style="color: var(--text-gray);">
                    <strong style="color: white;">Data Creării:</strong> <br>
                    {{-- Verificăm dacă data există pentru a evita eroarea --}}
                    {{ $task->created_at ? $task->created_at->format('d.m.Y H:i') : 'N/A' }}
                </p>
            </div>
            <div class="col-md-6">
                <p style="color: var(--text-gray);">
                    <strong style="color: white;">Ultima Modificare:</strong> <br>
                    {{ $task->updated_at ? $task->updated_at->format('d.m.Y H:i') : 'N/A' }}
                </p>
            </div>
        </div>

        <hr style="border-top: 1px solid var(--border); margin-bottom: 2rem;">

        <div class="d-flex gap-3">
            <a href="{{ route('tasks.edit', $task->id) }}" 
               style="background-color: #334155 !important; 
                      color: #ffffff !important; 
                      border-radius: 8px !important; 
                      font-weight: 700 !important; 
                      border: 1px solid #475569 !important;
                      padding: 12px 25px !important;
                      text-decoration: none !important;
                      display: inline-block;">
                <i class="bi bi-pencil me-2"></i> Editează
            </a>

            <a href="{{ route('tasks.index') }}" 
               style="background-color: #1e293b !important; 
                      color: #ffffff !important; 
                      border-radius: 8px !important; 
                      font-weight: 600 !important; 
                      border: 1px solid #334155 !important;
                      padding: 12px 25px !important;
                      text-decoration: none !important;
                      display: inline-block;">
                <i class="bi bi-arrow-left me-2"></i> Înapoi la listă
            </a>
        </div>
    </div>
</div>
@endsection