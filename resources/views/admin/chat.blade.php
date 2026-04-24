@extends('layouts.admin')

@section('page_title', 'Chat')
@section('content')

    <div class="grid grid-cols-12 gap-6 h-[calc(100vh-140px)] overflow-hidden">

        <div class="col-span-4 bg-white rounded-2xl shadow flex flex-col overflow-hidden">



            <div class="flex-1 overflow-y-auto">
                @foreach ($conversations as $c)
                    <a href="?nis={{ $c->nis }}"
                        class="block p-4 border-b hover:bg-blue-50
{{ $selectedNis == $c->nis ? 'bg-blue-100' : '' }}">

                        <div class="font-semibold">
                            NIS {{ $c->nis }}
                        </div>

                        <div class="text-sm text-gray-500">
                            Klik untuk buka percakapan
                        </div>

                    </a>
                @endforeach

            </div>

        </div>




        <div class="col-span-8 bg-white rounded-2xl shadow flex flex-col h-full overflow-hidden">
            @if ($selectedNis)
                <div class="p-4 border-b font-semibold">
                    Chat Siswa NIS {{ $selectedNis }}
                </div>


                <div id="chatBox" class="flex-1 min-h-0 overflow-y-auto p-5 space-y-3 bg-slate-50">

                    @foreach ($messages as $msg)
                        <div class="{{ $msg->sender_role == 'admin' ? 'text-right' : 'text-left' }}">

                            <span
                                class="
inline-block px-4 py-2 rounded-2xl text-sm
{{ $msg->sender_role == 'admin' ? 'bg-blue-600 text-white' : 'bg-gray-200' }}
">

                                {{ $msg->message }}

                            </span>

                        </div>
                    @endforeach

                </div>



                <form method="POST" action="/admin/chat/reply" class="p-4 border-t bg-white shrink-0">

                    @csrf

                    <input type="hidden" name="nis" value="{{ $selectedNis }}">

                    <div class="flex gap-2">

                        <input name="message" class="flex-1 border rounded-xl px-4 py-3" placeholder="type a message...">

                        <button class="bg-blue-600 text-white px-6 rounded-xl">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="size-6">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                            </svg>

                        </button>

                    </div>

                </form>
            @else
                <div class="m-auto text-gray-400 text-lg">
                    Pilih siswa untuk membuka chat
                </div>
            @endif

        </div>

    </div>

    <script>
        function loadAdminChat() {

            let nis = "{{ $selectedNis }}";

            if (!nis) return;

            fetch('/admin/chat/messages/' + nis)

                .then(res => res.json())

                .then(data => {

                    let html = '';

                    data.forEach(msg => {

                        if (msg.sender_role == 'admin') {
                            html += `
                            <div class="text-right">
                            <span class="inline-block bg-blue-600 text-white px-4 py-2 rounded-2xl text-sm">
                            ${msg.message}
                            </span>
                            </div>
                            `;
                        } else {
                            html += `
                            <div class="text-left">
                            <span class="inline-block bg-gray-200 px-4 py-2 rounded-2xl text-sm">
                            ${msg.message}
                            </span>
                            </div>
                            `;
                        }

                    });

                    let box = document.getElementById('chatBox');

                    if (box) {
                        box.innerHTML = html;

                        box.scrollTop = box.scrollHeight;
                    }

                });

        }


        setInterval(loadAdminChat, 3000);
    </script>
@endsection
