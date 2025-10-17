# 🌐 Tes Frontend Developer – ORDO  

![Website Preview](public/assets/preview/preview.png)

Proyek ini dibangun menggunakan **Laravel 12** sebagai framework utama dengan fokus pada **implementasi desain dari Figma** serta **optimasi tampilan untuk resolusi 1440px dan 1920px**.

---

## 🚀 Tech Stack

- **Framework:** Laravel 12  
- **Frontend:** Blade Template Engine, SCSS  
- **Styling:** Custom SCSS + Responsive Design  
- **Build Tools:** Laravel Mix / Vite  
- **Version Control:** Git & GitHub  

---

## 🧩 Fitur Utama

- Tampilan **modern dan clean** sesuai desain Figma  
- **Responsive layout** yang dioptimasi untuk resolusi:
  - 1440px (desktop standar)
  - 1920px (layar lebar)
- Struktur kode yang **modular dan mudah dikembangkan**
- Menggunakan **_mixin.scss** untuk mengatur breakpoints custom
- Setiap section telah dibuat sesuai dengan ketentuan dan detail visual di Figma
- Penambahan **efek gradasi blur lingkaran warna** sebagai elemen dekoratif di background

---

## 🗂️ Struktur Folder

project-root/
├── app/
├── bootstrap/
├── config/
├── public/
│ ├── assets/ # Berisi file CSS, JS, dan gambar
│ └── assets/preview/ # Berisi screenshot tampilan website
├── resources/
│ ├── views/ # Blade templates
│ ├── sass/ # File SCSS termasuk _mixin.scss
│ └── js/
├── routes/
│ └── web.php
├── .env
├── package.json
├── vite.config.js / webpack.mix.js
└── README.md

---

## 🎯 Bagian Tersulit

Bagian tersulit dalam proses pembangunan website ini bagi saya yaitu menyesuaikan ketentuan terkait persamaan jarak dengan desain Figma.
Jika ukuran dan jarak antar elemen benar - benar disamakan dengan Figma, maka tampilan di browser akan terlihat terlalu renggang dan tidak proporsional. Oleh karena itu, diperlukan penyesuaian ulang ukuran dan jarak antar elemen agar lebih presisi ketika diterapkan dalam bentuk website sebenarnya.

Selain itu, tantangan lain terdapat pada penerapan efek floating image di beberapa section yang digunakan untuk mempercantik tampilan.
Pada bagian ini memerlukan perhatian khusus pada posisi, serta keseimbangan visual antar elemen agar tidak mengganggu fokus utama pengguna.

---

## 🌟 Penilaian Pribadi

Secara keseluruhan, saya merasa sangat puas terhadap hasil akhir website ini. Website mampu menampilkan desain yang sesuai dengan Figma baik dari struktur, pemilihan warna, tata letak, hingga ukuran elemen. Meskipun terdapat improvisasi kecil pada jarak antar elemen, hasil akhirnya tetap terlihat presisi dan nyaman dilihat.

Selain itu, penulisan kode yang rapi dan terstruktur membuat proyek ini mudah untuk dikembangkan lebih lanjut, sekaligus memberikan kepuasan tersendiri terhadap hasil akhir yang dicapai.

