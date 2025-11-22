@component('mail::message')
# Pesan Baru dari Kontak Form

Ada pesan masuk dari formulir **Contact Us** di website Pandanan App.

| Detail Pengirim | |
| :--- | :--- |
| **Nama** | {{ $data['name'] }} |
| **Email** | {{ $data['email'] }} |
| **Subjek** | {{ $data['subject'] }} |

---

**Pesan:**
{{ $data['body'] }}

---

@component('mail::button', ['url' => 'mailto:' . $data['email']])
Balas ke Pengirim
@endcomponent

Terima Kasih,<br>
{{ config('app.name') }}
@endcomponent