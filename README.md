# WPU WordPress Portfolio

Source code situs portfolio yang saya bangun bareng AI di seri WordPress WPU (Agustus–Desember 2026), dari tema sampai block buatan sendiri.

Isinya satu tema dan dua plugin:

| Folder | Isinya | Dibahas di |
|---|---|---|
| [`themes/sandhika-galih-portfolio`](themes/sandhika-galih-portfolio) | Block theme portfolio developer, dibikin bareng Claude Code. Tampilan responsifnya dirapihin di episode delapan | Episode 6 & 8 |
| [`plugins/wpu-contact-form`](plugins/wpu-contact-form) | Form kontak pakai shortcode `[wpu_contact_form]`. Ada validasi, sanitasi, nonce, honeypot anti-spam, dan pesannya kesimpen di menu **Pesan Masuk** | Episode 7 |
| [`plugins/wpu-project-card`](plugins/wpu-project-card) | Custom block **Kartu Project**: judul, deskripsi, badge tech stack, link Demo & Repo | Episode 9 |

## Cara pasang

1. Download repo ini (**Code → Download ZIP**), atau clone.
2. Copy dua folder plugin ke `wp-content/plugins/`, terus aktifin **WPU Contact Form** dan **WPU Kartu Project** di menu **Plugins**.
3. Copy folder tema ke `wp-content/themes/`, terus aktifin **Sandhika Galih Portfolio** di **Appearance → Themes**.
   Aktifin plugin dulu, baru tema. Halaman Home pakai block Kartu Project.
4. Bikin halaman **Kontak** (slug `kontak`), isi pakai shortcode:
   ```
   [wpu_contact_form]
   ```
5. Bikin halaman **Projects** (slug `projects`), isi pakai block **Kartu Project**. Template `page-projects` otomatis nyusun kartunya jadi grid.

Kalau mau upload lewat dashboard (**Upload Theme** / **Upload Plugin**), zip dulu tiap foldernya satu-satu.

Buat nyoba di laptop, saya pakai [WordPress Studio](https://developer.wordpress.com/studio/). Udah dites di WordPress 7.2.

## Mau dipakai buat portfolio kalian?

Silakan. Tapi isinya portfolio saya, jadi ganti dulu pakai punya kalian: nama, profil, dan project di **Appearance → Editor → Templates → Index**, juga link GitHub/LinkedIn di footer.

Dan isi portfolio-nya tetap harus project kalian sendiri. AI bisa bantu bikin situsnya, tapi nggak bisa bikinin project-nya.

## Lisensi

[GPL v2 atau lebih baru](LICENSE), sama kayak WordPress.

Kalau repo ini bermanfaat, kasih ⭐ ya.

#janganlupatitikkoma
