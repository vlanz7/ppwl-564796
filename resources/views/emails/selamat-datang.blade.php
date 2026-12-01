<x-mail::message>
# Selamat Datang di Hoshizora Gakuin!

Halo {{ $user->name }},

Terima kasih telah mendaftar dan bergabung dengan **Hoshizora Gakuin**.

Sekarang kamu sudah dapat melihat berbagai program pelatihan yang tersedia dan memilih program yang sesuai dengan minatmu.

<x-mail::button :url="route('home')">
Lihat Program
</x-mail::button>

Jika kamu memiliki pertanyaan, silakan hubungi pihak Hoshizora Gakuin.

Salam hangat,

**Hoshizora Gakuin**
</x-mail::message>
