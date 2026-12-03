Pesan baru dari website portofolio

Nama  : {!! $contactMessage->name !!}
Email : {!! $contactMessage->email !!}
Waktu : {{ $contactMessage->created_at->format('d M Y H:i') }}

{!! $contactMessage->message !!}
