<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatMessage;

class ChatController extends Controller
{

    public function messages()
    {
        $nis = auth()->user()->nis;

        return ChatMessage::where('nis', $nis)
            ->orderBy('id')
            ->get();
    }


    public function send(Request $request)
    {
        $nis = auth()->user()->nis;

        ChatMessage::create([
            'nis' => $nis,
            'sender_role' => 'siswa',
            'message' => $request->message
        ]);


        $autoReplyExists = ChatMessage::where('nis', $nis)
            ->where('sender_role', 'admin')
            ->where('message', 'Harap tunggu jawaban dari admin.')
            ->exists();


        if (!$autoReplyExists) {

            ChatMessage::create([
                'nis' => $nis,
                'sender_role' => 'admin',
                'message' => 'Harap tunggu jawaban dari admin.'
            ]);
        }


        return response()->json([
            'success' => true
        ]);
    }


    public function adminChat(Request $request)
    {
        $selectedNis = $request->nis;

        $conversations =
            ChatMessage::select('nis')
            ->distinct()
            ->get();

        $messages = [];

        if ($selectedNis) {
            $messages =
                ChatMessage::where('nis', $selectedNis)
                ->orderBy('id')
                ->get();
        }

        return view(
            'admin.chat',
            compact(
                'conversations',
                'messages',
                'selectedNis'
            )
        );
    }


    public function reply(Request $request)
    {
        ChatMessage::create([
            'nis' => $request->nis,
            'sender_role' => 'admin',
            'message' => $request->message
        ]);

        return back();
    }

    public function getAdminMessages($nis)
    {
        return ChatMessage::where('nis', $nis)
            ->orderBy('id')
            ->get();
    }
}
