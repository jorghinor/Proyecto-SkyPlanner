<div class="card-architect group rounded-[2rem] p-6 cursor-grab active:cursor-grabbing animate__animated animate__fadeIn"
     data-id="{{ $story->id }}">

    <div class="flex justify-between items-start mb-4">
        <span class="px-3 py-1 rounded-lg bg-slate-100 text-[9px] font-black uppercase text-slate-400 border border-slate-200 tracking-tighter">
            {{ $story->scope ?? 'GENERAL' }}
        </span>
        <div class="h-2 w-2 rounded-full {{ $story->status == 'Done' ? 'bg-emerald-500' : ($story->status == 'In Progress' ? 'bg-fuchsia-500 animate-pulse' : 'bg-slate-300') }}"></div>
    </div>

    <h3 class="font-black text-slate-900 leading-tight mb-3 group-hover:text-fuchsia-600 transition-colors">
        {{ $story->title }}
    </h3>

    <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed mb-6 italic">
        "{{ $story->description }}"
    </p>

    <div class="flex items-center justify-between border-t border-slate-50 pt-4 mt-auto">
        <div class="flex items-center gap-2">
            <div class="h-8 w-8 rounded-xl bg-slate-900 flex items-center justify-center text-white font-black text-[10px] shadow-lg border-2 border-white overflow-hidden">
                @if($story->owner?->profile_photo_path)
                    <img src="{{ Storage::url($story->owner->profile_photo_path) }}" class="h-full w-full object-cover">
                @else
                    {{ substr($story->owner?->username ?? '?', 0, 1) }}
                @endif
            </div>
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">
                {{ $story->owner?->username ?? 'NONE' }}
            </span>
        </div>

        <div class="text-right">
            <p class="text-[8px] font-black text-slate-300 uppercase leading-none mb-1">Load</p>
            <p class="text-sm font-black text-slate-900 font-mono italic">{{ number_format($story->estimated_hours, 1) }}h</p>
        </div>
    </div>

    <!-- Quick Task Count -->
    @if($story->tasks_count > 0)
        <div class="mt-4 flex gap-1">
            @for($i=0; $i < min($story->tasks_count, 5); $i++)
                <div class="h-1 w-4 rounded-full bg-fuchsia-200"></div>
            @endfor
            @if($story->tasks_count > 5)
                <span class="text-[8px] font-bold text-fuchsia-400 ml-1">+{{ $story->tasks_count - 5 }}</span>
            @endif
        </div>
    @endif
</div>
