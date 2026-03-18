@extends('layouts.app')

@section('content')
<div class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 style="color: var(--accent); font-weight: 800; font-size: 2rem; margin: 0;">Lista Activități</h2>
            <p style="color: var(--text-gray); margin: 0;">Gestionați sarcinile într-un mod modern.</p>
        </div>
        <a href="{{ route('tasks.create') }}" 
       style="background-color: #334155 !important; 
              color: #ffffff !important; 
              border-radius: 8px !important; 
              font-weight: 700 !important; 
              border: 1px solid #475569 !important;
              padding: 10px 20px !important;
              text-decoration: none !important;
              display: inline-block;
              box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
        + Adaugă Activitate Nouă
    </a>
    </div>

    <div class="modern-card">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-auto">
                <label style="color: var(--text-gray); font-weight: 600;">Filtrează Stare:</label>
            </div>
            <div class="col-auto">
                <select name="stare" class="form-select" style="min-width: 150px;">
                    <option value="">Toate</option>
                    <option value="În curs" {{ request('stare') == 'În curs' ? 'selected' : '' }}>În curs</option>
                    <option value="Finalizată" {{ request('stare') == 'Finalizată' ? 'selected' : '' }}>Finalizată</option>
                    <option value="Anulată" {{ request('stare') == 'Anulată' ? 'selected' : '' }}>Anulată</option>
                </select>
            </div>
                    <div class="col-auto">
    <button type="submit" 
            class="btn" 
            style="background-color: #334155 !important; 
                   color: #ffffff !important; 
                   border-radius: 8px !important; 
                   font-weight: 600 !important; 
                   border: 1px solid #475569 !important;
                   padding: 8px 20px !important;
                   box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
        Aplică Filtrul
    </button>
</div>
        </form>
    </div>

    <div class="table-container shadow-lg p-0 overflow-hidden">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">ID</th>
                    <th>Detalii</th>
                    <th>Stare</th>
                    <th class="text-end pe-4">Acțiuni</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                <tr>
                    <td class="ps-4" style="color: var(--text-gray); font-weight: bold;">#{{ $task->id }}</td>
                    <td>
                        <div style="font-weight: 700;">{{ $task->nume }}</div>
                        <div style="color: var(--text-gray); font-size: 0.8rem;">{{ $task->descriere }}</div>
                    </td>
                    <td>
                        @php
                            $color = match($task->stare) {
                                'În curs' => '#60a5fa',
                                'Finalizată' => '#10b981',
                                'Anulată' => '#fb7185',
                                default => '#94a3b8'
                            };
                        @endphp
                        <span style="color: {{ $color }}; background: {{ $color }}20; border: 1px solid {{ $color }}50; padding: 4px 12px; border-radius: 50px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase;">
                            {{ $task->stare }}
                        </span>
                    </td>
                                <td class="pe-4 py-4 text-end">
    {{-- Container fix pentru a păstra totul pe o linie dreaptă --}}
    <div style="display: flex; justify-content: flex-end; align-items: center; gap: 10px; height: 100%;">
        
        {{-- Vizualizare --}}
        <a href="{{ route('tasks.show', $task->id) }}" 
           style="display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; color: #60a5fa; background: rgba(96, 165, 250, 0.1); border: 1px solid rgba(96, 165, 250, 0.2); border-radius: 12px; text-decoration: none; transition: 0.3s;" 
           title="Detalii">
            <i class="bi bi-eye" style="font-size: 1.1rem; line-height: 0;"></i>
        </a>
        
        {{-- Editare --}}
        <a href="{{ route('tasks.edit', $task->id) }}" 
           style="display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; color: #fbbf24; background: rgba(251, 191, 36, 0.1); border: 1px solid rgba(251, 191, 36, 0.2); border-radius: 12px; text-decoration: none; transition: 0.3s;" 
           title="Editează">
            <i class="bi bi-pencil" style="font-size: 1.1rem; line-height: 0;"></i>
        </a>
        
        {{-- Ștergere - Formularul acum este integrat fără să decaleze restul --}}
        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" 
              onsubmit="return confirm('Sigur vrei să ștergi?');" 
              style="margin: 0; padding: 0; display: flex; align-items: center;">
            @csrf
            @method('DELETE')
            <button type="submit" 
                    style="display: flex; align-items: center; justify-content: center; width: 40px; height: 40px; color: #fb7185; background: rgba(251, 113, 133, 0.1); border: 1px solid rgba(251, 113, 133, 0.2); border-radius: 12px; cursor: pointer; border: none; transition: 0.3s;">
                <i class="bi bi-trash" style="font-size: 1.1rem; line-height: 0;"></i>
            </button>
        </form>
    </div>
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-5">
        <div style="background: rgba(255, 255, 255, 0.03); padding: 10px 25px; border-radius: 50px; border: 1px solid rgba(255, 255, 255, 0.05); box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
            <div class="custom-pagination">
                {{ $tasks->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection

<style>
    /* Ascundem textul informativ care încarcă vizual sub tabel */
    .custom-pagination nav div:first-child {
        display: none !important;
    }

    /* Containerul paginării - spațiere și aliniere */
    .custom-pagination .pagination {
        margin: 0 !important;
        gap: 10px !important;
        border: none !important;
    }

    /* Stilul de bază pentru butoanele de pagină (Suriu închis) */
    .custom-pagination .page-link {
        background-color: #334155 !important; /* Gri suriu ca la butoanele tale */
        color: #ffffff !important;           /* Text alb clar */
        border: 1px solid #475569 !important;
        border-radius: 8px !important;       /* Colțuri ușor rotunjite, nu cerc */
        padding: 8px 16px !important;
        font-weight: 600;
        transition: all 0.2s ease;
    }

    /* PAGINA ACTIVĂ (Ex: numărul 2 pe care nu îl vedeai) */
    .custom-pagination .page-item.active .page-link {
        background-color: #1873bd !important; /* Verde accent puternic */
        border-color: #1873bd
         !important;
        color: #ffffff !important;           /* Text alb pe fundal verde */
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
    }

    /* Efect la trecerea mouse-ului */
    .custom-pagination .page-link:hover {
        background-color: #475569 !important;
        color: #ffffff !important;
    }

    /* Dezactivat (Săgeți când nu mai există pagini) */
    .custom-pagination .page-item.disabled .page-link {
        background-color: #1e293b !important;
        color: #64748b !important;
        border-color: #334155 !important;
        opacity: 0.6;
    }
</style>