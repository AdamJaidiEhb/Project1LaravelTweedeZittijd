@php
    $selected = old('tags', $news->tags->pluck('id')->all());
@endphp
<div>
    <label class="block text-sm font-medium">Tags</label>
    <select name="tags[]" multiple class="mt-1 w-full border rounded p-2">
        @foreach($tags as $tag)
            <option value="{{ $tag->id }}" {{ in_array($tag->id, $selected) ? 'selected' : '' }}>
                {{ $tag->name }}
            </option>
        @endforeach
    </select>
    <p class="text-xs text-gray-500 mt-1">Meerdere selecteren met Ctrl/Cmd</p>
</div>
