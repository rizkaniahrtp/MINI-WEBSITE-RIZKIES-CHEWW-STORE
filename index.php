<?php
// $rizkies_cheww = [
//   [
//     "id_produk" => 1,
//     "nama_produk" => "Original Kies",
//     "deskripsi" => "Cookies klasik dengan choco chips manis dan tekstur lembut-renyah.",
//     "harga" => 12000,
//     "stok" => 17,
//     "gambar" => "original-kies.jpg",
//     "kategori" => "makanan",
//     "tanggal_input" => "2024-03-27"
//   ],
//   [
//     "id_produk" => 2,
//     "nama_produk" => "Choco Cheww",
//     "deskripsi" => "Donat lembut dengan topping coklat lumer yang bikin nagih.",
//     "harga" => 12000,
//     "stok" => 12,
//     "gambar" => "choco-cheww.jpg",
//     "kategori" => "makanan",
//     "tanggal_input" => "2025-04-11"
//   ],
//   [
//     "id_produk" => 3,
//     "nama_produk" => "Velvet Kies",
//     "deskripsi" => "Cookies red velvet dengan keju gurih dan aroma khas.",
//     "harga" => 16000,
//     "stok" => 13,
//     "gambar" => "velvet-kies.jpg",
//     "kategori" => "makanan",
//     "tanggal_input" => "2024-05-03"
//   ],
//   [
//     "id_produk" => 4,
//     "nama_produk" => "Minty Oreo",
//     "deskripsi" => "Donat mint segar dipadukan dengan crumble Oreo yang crunchy.",
//     "harga" => 12000,
//     "stok" => 20,
//     "gambar" => "minty-oreo.jpg",
//     "kategori" => "makanan",
//     "tanggal_input" => "2025-07-19"
//   ],
//   [
//     "id_produk" => 5,
//     "nama_produk" => "Hazelnut Latte Cheww",
//     "deskripsi" => "Latte creamy dengan aroma hazelnut yang hangat dan nikmat.",
//     "harga" => 18000,
//     "stok" => 9,
//     "gambar" => "hazelnut-latte-cheww.jpg",
//     "kategori" => "minuman",
//     "tanggal_input" => "2025-02-13"
//   ],
//   [
//     "id_produk" => 6,
//     "nama_produk" => "Dark Choco Kies",
//     "deskripsi" => "Cookies dark chocolate dengan rasa coklat intens dan tidak terlalu manis.",
//     "harga" => 16000,
//     "stok" => 7,
//     "gambar" => "dark-choco-kies.jpg",
//     "kategori" => "makanan",
//     "tanggal_input" => "2024-04-23"
//     ],
//     [
//     "id_produk" => 7,
//     "nama_produk" => "Iced Latte Cheww",
//     "deskripsi" => "Latte dingin segar dengan perpaduan susu creamy dan espresso kuat.",
//     "harga" => 18000,
//     "stok" => 10,
//     "gambar" => "iced-latte-cheww.jpg",
//     "kategori" => "minuman",
//     "tanggal_input" => "2024-12-10"
//   ],
//   [
//     "id_produk" => 8,
//     "nama_produk" => "Latte Cheww",
//     "deskripsi" => "Latte hangat beraroma lembut, cocok untuk dinikmati kapan saja.",
//     "harga" => 18500,
//     "stok" => 13,
//     "gambar" => "latte-cheww.jpg",
//     "kategori" => "minuman",
//     "tanggal_input" => "2025-01-21"
//   ],
//   [
//     "id_produk" => 9,
//     "nama_produk" => "Matcha Kies",
//     "deskripsi" => "Cookies matcha premium dengan rasa earthy dan manis seimbang.",
//     "harga" => 16000,
//     "stok" => 15,
//     "gambar" => "matcha-kies.jpg",
//     "kategori" => "makanan",
//     "tanggal_input" => "2025-07-17"
//   ],
//   [
//     "id_produk" => 10,
//     "nama_produk" => "Matcha Latte Cheww",
//     "deskripsi" => "Matcha latte creamy dengan rasa matcha autentik dan menenangkan.",
//     "harga" => 18500,
//     "stok" => 11,
//     "gambar" => "matcha-latte-cheww.jpg",
//     "kategori" => "minuman",
//     "tanggal_input" => "2025-05-15"
//   ]
// ];

require("function.php");

    $query = query("SELECT * FROM produk ORDER BY tanggal_input DESC");
    $produk = $query;

    if(isset($_POST['tombol_search'])){
        
        $produk = search_data($_POST['keyword']);
    }

?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE v4 | Dashboard</title>

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a Free Bootstrap 5 Admin Dashboard, 30 example pages using Vanilla JS. Fully accessible with WCAG 2.1 AA compliance."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel, WCAG compliant"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="dist/css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css"
      integrity="sha256-tXJfXfp6Ewt1ilPzLDtQnJV4hclT9XuaZUKyUvmyr+Q="
      crossorigin="anonymous"
      media="print"
      onload="this.media='all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="dist/css/adminlte.min.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <!-- apexcharts -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/apexcharts@3.37.1/dist/apexcharts.css"
      integrity="sha256-4MX+61mt9NVvvuPjUWdUdyfZfxSB1/Rf9WtqRHgG5S0="
      crossorigin="anonymous"
    />

    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.5.3/dist/css/jsvectormap.min.css"
      integrity="sha256-+uGLJmmTKOqBr+2E6KDYs/NRsHxSkONXFHUL0fy2O/4="
      crossorigin="anonymous"
    />
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <nav class="app-header navbar navbar-expand bg-body">
        <!--begin::Container-->
        <div class="container-fluid">
          <!--begin::Start Navbar Links-->
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="#" class="nav-link">Home</a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="#" class="nav-link">Contact</a>
            </li>
          </ul>
          <!--end::Start Navbar Links-->

          <!--begin::End Navbar Links-->
          <ul class="navbar-nav ms-auto">
            <!--begin::Navbar Search-->
            <li class="nav-item">
              <a class="nav-link" data-widget="navbar-search" href="#" role="button">
                <i class="bi bi-search"></i>
              </a>
            </li>
            <!--end::Navbar Search-->

            <!--begin::User Menu Dropdown-->
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img
                  src="img/foto-profil.jpg"
                  class="user-image rounded-circle shadow"
                  alt="User Image"
                />
                <span class="d-none d-md-inline">Rizkania Hartika Putri</span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <!--begin::User Image-->
                <li class="user-header text-bg-primary">
                  <img
                    src="img/foto-profil.jpg"
                    class="rounded-circle shadow"
                    alt="User Image"
                  />
                  <p>
                    Rizkania Hartika Putri - Web Developer
                    <small>Member Naquinity since August 2024</small>
                  </p>
                </li>
                <!--end::User Image-->
                
                <!--begin::Menu Footer-->
                <li class="user-footer">
                  <a href="#" class="btn btn-default btn-flat">Profile</a>
                  <a href="#" class="btn btn-default btn-flat float-end">Sign out</a>
                </li>
                <!--end::Menu Footer-->
              </ul>
            </li>
            <!--end::User Menu Dropdown-->
          </ul>
          <!--end::End Navbar Links-->
        </div>
        <!--end::Container-->
      </nav>
      <!--end::Header-->
      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="index.php" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="dist/assets/img/AdminLTELogo.png"
              alt="AdminLTE Logo"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">Tugas Pertemuan 9</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper">
          <nav class="mt-2">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              role="navigation"
              aria-label="Main navigation"
              data-accordion="false"
              id="navigation"
            >
              <li class="nav-item menu-open">
                <a href="#" class="nav-link active">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>
                    Data Master
                    <i class="nav-arrow bi bi-chevron-right"></i>
                  </p>
                </a>
                <ul class="nav nav-treeview">
                  <li class="nav-item">
                    <a href="dist/index.html" class="nav-link active">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Data Produk</p>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="./index2.html" class="nav-link">
                      <i class="nav-icon bi bi-circle"></i>
                      <p>Data Kategori</p>
                    </a>
                  </li>
                </ul>
              </li>

              <li class="nav-header">AUTENTIKASI</li>
              <li class="nav-item">
                <a href="./generate/theme.html" class="nav-link">
                  <i class="nav-icon bi bi-palette"></i>
                  <p>Sign Out</p>
                </a>
              </li>

            </ul>
            <!--end::Sidebar Menu-->
          </nav>
        </div>
        <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->

      <!-- ====================================================================================== -->
      <!--  MAIN SECTION -->
      <!-- ====================================================================================== -->

      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h3 class="mb-3 fw-bold">Data Produk</h3>
                <a href="tambah_data.php">
                  <button class="btn-sm btn btn-primary">Tambah Data</button>
                </a>
              </div>
              <div class="col-sm-6 d-flex flex-column align-items-end">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Data Produk</li>
                </ol>
                <form class="mt-2" method="POST">
                  <div class="input-group">
                  <input 
                    type="text" 
                    class="form-control" 
                    name="keyword" 
                    placeholder="Cari produk..."
                  >
                  <button class="btn btn-primary" type="submit" name="tombol_search">
                    <i class="bi bi-search"></i> Cari
                  </button>
                </div>
                </form>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col">
              <!-- =============== ISI TABEL ADA DI SINI =============== -->
                <table class="table table-striped table-hover">
                  <tr>
                    <th>No.</th>
                    <th>ID Produk</th>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Gambar</th>
                    <th>Kategori</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                  </tr>
                  <?php $no=1; ?>
                  <?php foreach($produk as $produk): ?>
                  <tr>
                    <td> <?= $no; ?> </td>
                    <td> <?= $produk['id_produk']?></td>
                    <td> <?= $produk['nama_produk'] ?> </td>
                    <td> <?= $produk['deskripsi'] ?> </td>
                    <td> Rp. <?= number_format($produk['harga'], 0, ',', '.'); ?> </td>
                    <td> <?= $produk['stok'] ?> </td>
                    <td><img src="img/<?= $produk['gambar']; ?>" width="50"></td>
                    <td> <?= $produk['kategori'] ?> </td>                    
                    <td> <?= date('d-m-Y', strtotime($produk['tanggal_input']))?></td>
                    <td>
                        <a href="edit_data.php?id_produk=<?= $produk['id_produk']; ?>&nama_produk=<?= $produk['nama_produk']; ?>&deskripsi=<?= $produk['deskripsi']; ?>&harga=<?= $produk['harga']; ?>&stok=<?= $produk['stok']; ?>&gambar=<?= $produk['gambar']; ?>&kategori=<?= $produk['kategori']; ?>">
                          <button class="btn-sm btn btn-success">Edit</button>
                        </a>
                        <a href="hapus_data.php?id=<?= $produk['id_produk'] ?>">
                            <button class="btn-sm btn btn-danger">Hapus</button>
                        </a>
                    </td>
                </tr>
                <?php $no++; ?>
                <?php endforeach; ?>
                </table>
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Bismillah Tugas Promnet IP A</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2025&nbsp;
        </strong>
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->

    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="dist/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    
    </body>
  <!--end::Body-->
</html>