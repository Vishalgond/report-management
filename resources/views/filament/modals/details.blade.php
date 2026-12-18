<div class="space-y-6">
    @foreach ($activity as $index => $item)
    <div class="flex flex-col md:flex-row {{ $index % 2 === 0 ? '' : 'md:flex-row-reverse' }} items-center gap-6 group transition-all duration-300">
        <div class="w-full md:w-1/2 p-4 border rounded-xl shadow-md group-hover:scale-[1.02] transform transition duration-300 bg-white">
            <h2 class="text-xl font-bold text-gray-800 mb-1">{{ $item->title }}</h2>
            <p class="text-sm text-gray-500 mb-1">{{ $item->short_description }}</p>
            <div className="text-sm text-gray-500 space-y-1">
                <p>
                    <strong>Created At:</strong>
                    <span class="text-yellow-500">{{$item->created_at}}</span>
                </p>

                <p>
                    <strong>Status:</strong>
                    <span class="text-{{$item->status_color}}-500">{{$item->status_title}}</span>
                </p>
            </div>

            <div className="space-y-3 text-sm text-gray-700 mt-4">
                <h4 className="text-lg font-bold mb-2">
                    User Information
                </h4>
                <div>
                    <span className="font-semibold">
                        Name:
                    </span>
                    {{$item->user->name}}
                </div>
                <div>
                    <span className="font-semibold">
                        Email:
                    </span>
                    {{$item->user->email}}
                </div>
                <div>
                    <span className="font-semibold">
                        Phone:
                    </span>
                    {{$item->user->meta_phone}}
                </div>
                @if($item->user->employee?->deparment)
                <div>
                    <span className="font-semibold">
                        Department:
                    </span>
                    {{$item->user->employee->deparment}}
                </div>
                @endif
                <div>
                    <span className="font-semibold">
                        Address:
                    </span>
                    {{$item->user->full_address}}
                </div>
            </div>

            <div className="text-sm text-gray-500 space-y-1 mt-4">
                <p>
                    <strong>Progress Details:</strong>
                    {{$item->description}}
                </p>
            </div>
        </div>
        <div class="w-32 h-32 rounded-full overflow-hidden shadow-lg">
            @foreach ($item->all_attachments as $index => $img)

            <img src="{{ $img }}"
                alt="{{ $item->title }}"
                class="w-full mb-2 h-full object-cover transition-transform duration-300 group-hover:scale-110" />
            @endforeach
        </div>
    </div>
    @endforeach
</div>