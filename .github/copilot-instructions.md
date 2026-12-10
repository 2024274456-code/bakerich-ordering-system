# Peraturan Projek BakeRich Pizza

## Stack
- PHP + HTML/CSS biasa. Tiada framework. Pangkalan data MySQL (XAMPP).

## Peraturan fail (WAJIB)
Satu halaman = satu fail. JANGAN letak kod halaman lain dalam fail yang salah.

| Halaman Figma | Fail |
|---|---|
| Homepage | index.php |
| Menu | menu.php |
| Product Detail + Add On | product.php |
| Cart | cart.php |
| Payment | checkout.php |
| Login | login.php |
| Register | register.php |
| My Order | my_order.php |
| Profile | profile.php |
| Contact Us | contact.php |
| Admin Dashboard | admin/dashboard.php |
| Manage Order | admin/manage_order.php |
| Manage Menu | admin/manage_menu.php |

## Pemisahan kod
- Navbar dan footer: hanya dalam includes/header.php dan includes/footer.php.
  Setiap halaman guna require, jangan tulis semula.
- Gaya CSS: hanya dalam assets/css/style.css. Jangan guna <style> dalam fail PHP.
- JavaScript: hanya dalam assets/js/. Jangan letak <script> panjang dalam fail PHP.
- Sambungan database: hanya dalam config/db.php.

## Cara kerja
- Bina SATU halaman setiap kali, ikut nama yang diminta.
- Jangan ubah fail halaman lain melainkan diminta.
- Selepas siap, senaraikan fail yang dicipta dan diubah.
- Guna warna dan kelas CSS sedia ada sebelum cipta yang baharu.