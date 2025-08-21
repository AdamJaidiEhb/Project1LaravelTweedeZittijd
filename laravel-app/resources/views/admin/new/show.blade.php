@if($news->tags->isNotEmpty())
    <div class="mt-2 flex flex-wrap gap-2">
        @foreach($news->tags as $tag)
            <span class="px-2 py-1 text-xs rounded bg-gray-200">{{ $tag->name }}</span>
        @endforeach
    </div>
@endif
