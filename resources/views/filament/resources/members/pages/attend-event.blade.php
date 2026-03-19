<x-filament-panels::page>
    {{-- Page content --}}
</x-filament-panels::page>
<x-filament-panels::page>
    <style>
        .member-card {
            cursor: pointer;
            transition: all 0.25s ease;
            border: 2px solid #e0e0e0;
            border-radius: 15px;
            background: white;
        }

        .member-card.is-present {
            background-color: #d4edda !important;
            border-color: #28a745 !important;
        }

        .initials-circle {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
        }

        .is-present .initials-circle {
            background-color: #c3e6cb !important;
            border-color: #28a745 !important;
        }

        .firstname-display {
            font-size: 1.1rem;
            font-weight: 700;
            display: block;
            color: #212529;
        }

        .lastname-display {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: #6c757d;
            display: block;
        }
    </style>

    <div class="flex justify-center mb-6">
        <div class="bg-white px-6 py-3 rounded-full shadow-sm border text-center">
            <span class="text-gray-500 text-sm">Total Présents :</span>
            <span class="text-2xl font-bold text-success ml-2">{{ count($presentMemberIds) }}</span>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
        @foreach($this->getMembers() as $member)
            @php $isPresent = in_array($member->id, $presentMemberIds); @endphp

            <div wire:click="togglePresence({{ $member->id }})"
                class="member-card p-4 text-center {{ $isPresent ? 'is-present' : '' }}">

                <div class="mb-2">
                    <div class="initials-circle mx-auto">
                        <span
                            class="font-bold text-primary">{{ substr($member->first_name, 0, 1) }}{{ substr($member->last_name, 0, 1) }}</span>
                    </div>
                </div>

                <div class="mb-2">
                    <span class="firstname-display">{{ $member->first_name }}</span>
                    <span class="lastname-display">{{ $member->last_name }}</span>
                </div>

                <div class="flex justify-center">
                    <span class="text-2xl">{{ \App\Helpers\CountryHelper::getFlag($member->nationality) }}</span>
                </div>
            </div>
        @endforeach
    </div>
</x-filament-panels::page>
