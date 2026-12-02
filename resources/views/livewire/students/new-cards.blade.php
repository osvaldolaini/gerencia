<div>
    <div class="flex justify-start p-0 tooltip tooltip-top" data-tip="Crachá novos alunos">
        <button class="btn btn-outline btn-accent" wire:click="showCardsModal()"
            class="flex items-center justify-center px-3 py-1 text-sm tracking-wide text-blue-500 transition-colors duration-200 rounded-lg sm:w-auto ">
            <svg class="w-6 h-6 " xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <title>profile-sharp</title>
                <g fill="none" stroke="currentColor" stroke-linecap="square" stroke-miterlimit="2" stroke-width="1.5">
                    <path d="M3.75 2.75h16.5v18.5H3.75z" />
                    <circle cx="12" cy="8" r="2.25" />
                    <path d="m8 15l1.2-2.25h5.6L16 15m-8 3.25h8" />
                </g>
            </svg>
            {{-- <span>Imprimir </span> --}}
        </button>
    </div>
    {{-- MODAL READ --}}
    <x-dialog-modal wire:model="showCards">
        <x-slot name="title">Detalhes</x-slot>
        <x-slot name="content">
            <dl class="text-gray-900 divide-y divide-gray-200 max-w dark:text-white dark:divide-gray-700">
                <div class="grid w-full grid-cols-2 gap-0 px-0 mx-0 space-x-2">
                    <div class="w-full col-span-1">
                        <fieldset class="w-full col-span-1 space-y-1 dark:text-gray-100">
                            <label for="Search" class="hidden">Pesquisar </label>
                            <div class="relative w-full">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-2">
                                    <button type="button" title="search" class="p-1 focus:outline-none focus:ring">
                                        <svg fill="currentColor" viewBox="0 0 512 512"
                                            class="w-4 h-4 dark:text-gray-100">
                                            <path
                                                d="M479.6,399.716l-81.084-81.084-62.368-25.767A175.014,175.014,0,0,0,368,192c0-97.047-78.953-176-176-176S16,94.953,16,192,94.953,368,192,368a175.034,175.034,0,0,0,101.619-32.377l25.7,62.2L400.4,478.911a56,56,0,1,0,79.2-79.195ZM48,192c0-79.4,64.6-144,144-144s144,64.6,144,144S271.4,336,192,336,48,271.4,48,192ZM456.971,456.284a24.028,24.028,0,0,1-33.942,0l-76.572-76.572-23.894-57.835L380.4,345.771l76.573,76.572A24.028,24.028,0,0,1,456.971,456.284Z">
                                            </path>
                                        </svg>
                                    </button>
                                </span>
                                <input type="text" placeholder="Pesquisar" wire:model.live="inputSearch"
                                    class="w-full py-3 pl-10 text-sm text-gray-900 border-blue-500 rounded-2xl focus:ring-primary-500 dark:bg-gray-700 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500"
                                    autofocus />
                            </div>
                        </fieldset>
                        @isset($students)
                            <div class="overflow-x-auto">
                                <table class="table">
                                    <tbody>
                                        @if ($students)
                                            @foreach ($students as $item)
                                                <tr class="hover:bg-gray-200 dark:hover:bg-gray-500">
                                                    <td>
                                                        <div class="flex items-center gap-3 cursor-pointer "
                                                            wire:click="selectPeople({{ $item->id }})">
                                                            <div class="avatar">
                                                                <div class="h-24 w-18">
                                                                    @if ($item->code_image)
                                                                        <div
                                                                            class="fixed h-24 border-2 border-gray-300 rounded-lg shadow-lg p-1bg-white w-18">
                                                                            <!-- Avatar pequeno -->
                                                                            <img src="{{ url('storage/student/' . $item->id . '/' . $item->code_image . '_list.png') }}"
                                                                                alt="Foto grande"
                                                                                class="w-full h-full rounded-lg">
                                                                        </div>
                                                                    @else
                                                                        <div class="avatar">
                                                                            <div
                                                                                class="relative w-8 rounded-full cursor-pointer">
                                                                                <x-application-logo
                                                                                    width="h-12"></x-application-logo>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="font-bold">
                                                                    {{ $item->setTitle() }}
                                                                </div>
                                                                <div class="text-sm opacity-50">Al.
                                                                    {{ $item->student_title }}
                                                                </div>
                                                            </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        @endisset
                    </div>
                    <div class="w-full col-span-1 space-y-1">
                        <div>
                            <label wire:model="free"
                                class="flex items-center gap-4 p-4 rounded-xl border-2 cursor-pointer transition
                    {{ $free
                        ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-500/10'
                        : 'border-slate-200 dark:border-slate-700 hover:border-indigo-300 dark:hover:border-indigo-500/50' }}">

                                <input type="checkbox" wire:model="free" value="1"
                                    class="checkbox checkbox-primary">
                                <span class="text-sm md:text-base font-medium text-slate-700 dark:text-slate-200">
                                    Autorizado a sair sem os pais?
                                </span>


                            </label>
                        </div>
                        <button class="w-full btn btn-accent " wire:click="printCards()">
                            Imprimir
                        </button>
                        @isset($selectedStudentsView)
                            <div class="overflow-x-auto">
                                <table class="table">
                                    <tbody>
                                        @if ($selectedStudentsView)
                                            @foreach ($selectedStudentsView as $item)
                                                <tr class="hover:bg-gray-200 dark:hover:bg-gray-500">
                                                    <td>
                                                        <div class="flex items-center gap-3 cursor-pointer "
                                                            wire:click="removePeople({{ $item->id }})">
                                                            <div class="avatar">
                                                                <div class="h-24 w-18">
                                                                    @if ($item->code_image)
                                                                        <div
                                                                            class="fixed h-24 border-2 border-gray-300 rounded-lg shadow-lg p-1bg-white w-18">
                                                                            <!-- Avatar pequeno -->
                                                                            <img src="{{ url('storage/student/' . $item->id . '/' . $item->code_image . '_list.png') }}"
                                                                                alt="Foto grande"
                                                                                class="w-full h-full rounded-lg">
                                                                        </div>
                                                                    @else
                                                                        <div class="avatar">
                                                                            <div
                                                                                class="relative w-8 rounded-full cursor-pointer">
                                                                                <x-application-logo
                                                                                    width="h-12"></x-application-logo>
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <div class="font-bold">
                                                                    {{ $item->setTitle() }}
                                                                </div>
                                                                <div class="text-sm opacity-50">Al.
                                                                    {{ $item->student_title }}
                                                                </div>
                                                            </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>

                        @endisset
                    </div>


                </div>
            </dl>
        </x-slot>
        <x-slot name="footer">
            <x-secondary-button wire:click="$toggle('showCards')" class="mx-2">
                Fechar
            </x-secondary-button>
        </x-slot>
    </x-dialog-modal>
    @section('scripts')
        <script>
            document.addEventListener('livewire:init', () => {
                Livewire.on('openPdfCards', ({
                    pdfPath
                }) => {
                    window.open(pdfPath, '_blank');
                })
            })
        </script>
    @endsection
</div>
