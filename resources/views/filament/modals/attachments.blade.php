<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
    @foreach ($images as $img)
        <div class="border rounded overflow-hidden shadow-sm">
            <img src="{{ $img }}"
                 alt="Attachment"
                 class="w-full h-40 object-cover" />
        </div>
    @endforeach
</div>
