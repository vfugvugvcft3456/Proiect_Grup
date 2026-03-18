@extends('layouts.app')

@section('title', 'Adaugă Activitate')

@section('content')
<div class="py-4">
    <h2 class="mb-4" style="color: var(--accent); font-weight: 800; font-size: 2rem; letter-spacing: -1px;">
        Adaugă Activitate Nouă
    </h2>

    <form action="{{ route('tasks.store') }}" method="POST" 
          class="modern-card" 
          style="background: var(--bg-card); border: 1px solid var(--border); border-radius: 24px; padding: 30px; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
        @csrf

        <div class="mb-4">
            <label for="nume" class="form-label" style="color: var(--text-gray); font-size: 0.9rem; font-weight: 600; margin-bottom: 8px; display: block;">
                Nume Activitate
            </label>
            <input type="text" name="nume" id="nume" 
                   style="background: #1e293b; border: 1px solid #334155; color: white; border-radius: 8px; padding: 12px 15px; width: 100%; outline: none;" 
                   value="{{ old('nume') }}" placeholder="Ce vrei să realizezi?" required>
        </div>

        <div class="mb-4">
            <label for="descriere" class="form-label" style="color: var(--text-gray); font-size: 0.9rem; font-weight: 600; margin-bottom: 8px; display: block;">
                Descriere
            </label>
            <textarea name="descriere" id="descriere" 
                      style="background: #1e293b; border: 1px solid #334155; color: white; border-radius: 8px; padding: 12px 15px; width: 100%; outline: none;" 
                      rows="4" placeholder="Adaugă detalii..." required>{{ old('descriere') }}</textarea>
        </div>

        <div class="mb-5">
            <label for="stare" class="form-label" style="color: var(--text-gray); font-size: 0.9rem; font-weight: 600; margin-bottom: 8px; display: block;">
                Status Inițial
            </label>
            <select name="stare" id="stare" 
                    style="background: #1e293b; border: 1px solid #334155; color: white; border-radius: 8px; padding: 12px 15px; width: 100%; outline: none; appearance: auto;" required>
                <option value="" disabled selected>Alege starea...</option>
                <option value="În curs">În curs</option>
                <option value="Finalizată">Finalizată</option>
                <option value="Anulată">Anulată</option>
            </select>
        </div>

        <div class="d-flex gap-3 align-items-center">
            <button type="submit" 
                    style="background-color: #334155 !important; 
                           color: #ffffff !important; 
                           border-radius: 8px !important; 
                           font-weight: 700 !important; 
                           border: 1px solid #475569 !important;
                           padding: 12px 25px !important;
                           cursor: pointer;
                           transition: 0.3s;">
                Salvează Activitatea
            </button>
            
            <a href="{{ route('tasks.index') }}" 
               style="background-color: transparent !important; 
                      color: var(--text-gray) !important; 
                      border: 1px solid #334155 !important; 
                      border-radius: 8px !important; 
                      padding: 12px 25px !important;
                      text-decoration: none !important;
                      font-weight: 600;">
                Renunță
            </a>
        </div>
    </form>
</div>
@endsection