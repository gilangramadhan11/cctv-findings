<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme text-popp">
          <div class="app-brand demo mb-3">
            <a href="../../../index.php" class="app-brand-link app-brand justify-content-start">
              <img src="../../../assets/img/icons/brands/Nabati.png" width="100">
            </a>

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
              <i class="bx bx-chevron-left bx-sm align-middle"></i>
            </a>
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboard -->
            <?php if($_SESSION['level'] == "User") {
            ?>
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">CCTV</span>
            </li>
            <li class="menu-item">
              <a href="../../cctv/temuan/lihat.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cctv"></i>
                <div data-i18n="Account Settings">Temuan CCTV</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../../cctv/rekap/lihat.php" class="menu-link">
                <i class="menu-icon tf-icons bx bxs-report"></i>
                <div data-i18n="Account Settings">Statistik Temuan</div>
              </a>
            </li>
           <?php }elseif ($_SESSION['level'] == "Admin" OR $_SESSION['level'] == "Super" OR $_SESSION['level'] == "Visitor") {
            ?>
            <li class="menu-item">
              <a href="../../../index.php" class="menu-link active">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div data-i18n="Analytics">Dashboard</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../../../landing-page.php" class="menu-link active" target="_blank">
                <i class="menu-icon tf-icons bx bx-infinite"></i>
                <div data-i18n="Analytics">Landing Page</div>
              </a>
            </li>
            <?php } ?>

            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">HC Services</span>
            </li>
            <li class="menu-item">
              <a href="../../hc_services/pelayanan/view.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-support"></i>
                <div data-i18n="Account Settings">Pelayanan</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../../hc_services/pelayanan/closed.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-archive"></i>
                <div data-i18n="Account Settings">Data Closed</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../../hc_services/pelayanan/voice-call.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-user-voice"></i>
                <div data-i18n="Account Settings">Voice Call</div>
              </a>
            </li>
            <li class="menu-item">
              <a
                href="../../hc_services/keperluan/view.php"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-message-rounded-detail"></i>
                <div data-i18n="Support">Kategori Keperluan</div>
              </a>
            </li>
            <?php if($_SESSION['level'] == "User") {

            }elseif ($_SESSION['level'] == "Super" OR $_SESSION['level'] == "Visitor" OR $_SESSION['id_departemen'] == "18") {
            ?>
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">CCTV</span>
            </li>
            <li class="menu-item">
              <a href="../../cctv/temuan/lihat.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-cctv"></i>
                <div data-i18n="Account Settings">Temuan CCTV</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../../cctv/rekap/lihat.php" class="menu-link">
                <i class="menu-icon tf-icons bx bxs-report"></i>
                <div data-i18n="Account Settings">Statistik Temuan</div>
              </a>
            </li>
            <!-- <li class="menu-item">
              <a href="../../cctv/kamera/lihat.php" class="menu-link">
                <i class="menu-icon tf-icons bx bxs-webcam"></i>
                <div data-i18n="Account Settings">List Kamera</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-list-check"></i>
                <div data-i18n="">Form Checklist</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="../../cctv/checklist/tambah.php" class="menu-link">
                    <div data-i18n="Basic">Tambah Form Checklist</div>
                  </a>
                </li>
              </ul>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="../../cctv/checklist/lihat.php" class="menu-link">
                    <div data-i18n="Basic">Lihat Form Checklist</div>
                  </a>
                </li>
              </ul>
            </li> -->
           <?php } ?>

            <?php if($_SESSION['level'] == "User") {

            }elseif ($_SESSION['level'] == "Super") {
            ?>
            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Kelola Data</span>
            </li>
            <li class="menu-item">
              <a
                href="../../hc_services/karyawan/view.php"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-user-circle"></i>
                <div data-i18n="Support">Data Karyawan</div>
              </a>
            </li>
            <li class="menu-item">
              <a
                href="../../hc_services/pic_serve/view.php"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-user-pin"></i>
                <div data-i18n="Support">Data PIC Serve</div>
              </a>
            </li>
            <li class="menu-item">
              <a
                href="../../hc_services/keperluan/view.php"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-message-rounded-detail"></i>
                <div data-i18n="Support">Kategori Keperluan</div>
              </a>
            </li>
            <li class="menu-item">
              <a
                href="../../cctv/pelanggaran/lihat.php"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-error"></i>
                <div data-i18n="Support">Jenis Pelanggaran</div>
              </a>
            </li>
            <li class="menu-item">
              <a
                href="../../cctv/departemen/lihat.php"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-building"></i>
                <div data-i18n="Support">Departemen</div>
              </a>
            </li>
            <li class="menu-item">
              <a
                href="../../cctv/pic/lihat.php"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-user-pin"></i>
                <div data-i18n="Support">PIC</div>
              </a>
            </li>
            <li class="menu-item">
              <a
                href="../../cctv/pic_feedback/lihat.php"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-user-pin"></i>
                <div data-i18n="Support">PIC Feedback</div>
              </a>
            </li>
            <!-- <li class="menu-item">
              <a
                href="../../cctv/dvr/lihat.php"
                class="menu-link"
              >
                <i class="menu-icon tf-icons bx bx-radio"></i>
                <div data-i18n="Support">DVR</div>
              </a>
            </li> -->
            <?php } ?>

            <li class="menu-header small text-uppercase">
              <span class="menu-header-text">Account</span>
            </li>
              <?php if($_SESSION['level'] == "User") {

              }elseif ($_SESSION['level'] == "Super") {
              ?>
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-user"></i>
                <div data-i18n="Account Settings">Akun Pengguna</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="../../../account/profile.php" class="menu-link">
                    <div data-i18n="Account">My Profile</div>
                  </a>
                </li>
              </ul>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="../../../account/user.php" class="menu-link">
                    <div data-i18n="Account">Manajemen User</div>
                  </a>
                </li>
              </ul>
              <?php } ?>
            </li>
            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-lock-alt"></i>
                <div data-i18n="Authentications">Autentikasi</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item">
                  <a href="../pages/logout.php" class="menu-link" target="_blank">
                    <div data-i18n="Basic">Login</div>
                  </a>
                </li>
                <?php if($_SESSION['level'] == "User") {

                }elseif ($_SESSION['level'] == "Super") {
                ?>
                <?php } ?>
              </ul>
            </li>
          </ul>
        </aside>