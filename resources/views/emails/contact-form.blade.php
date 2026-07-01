@component('mail::message')
# Pesan Kontak Baru

Anda telah menerima pesan kontak baru dari website:

**Nama:** {{ $data['name'] }}  
**Email:** {{ $data['email'] }}  
**Subjek:** {{ $data['subject'] }}

**Pesan:**  
{{ $data['message'] }}

Terima kasih,<br>
{{ config('app.name') }}
@endcomponent
