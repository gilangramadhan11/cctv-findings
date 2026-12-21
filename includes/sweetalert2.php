<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="sweetalert2.all.min.js"></script>

<script src="sweetalert2.min.js"></script>
<link rel="stylesheet"  href="sweetalert2.min.css">

<?php if(isset($_SESSION['status_login'])) : ?>
        <script>
          const Toast = Swal.mixin({
			  toast: true,
			  position: 'top-end',
			  showConfirmButton: false,
			  timer: 3000,
			  timerProgressBar: true,
			  didOpen: (toast) => {
			    toast.addEventListener('mouseenter', Swal.stopTimer)
			    toast.addEventListener('mouseleave', Swal.resumeTimer)
			  }
			})

			Toast.fire({
			  icon: '<?php echo $_SESSION['status_code']; ?>',
			  title: '<?php echo $_SESSION['status_login']; ?>'
			})
        </script>
       <?php  unset($_SESSION['status_login']); ?>
     <?php endif; ?>