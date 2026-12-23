<x-layouts.app title="SweetAlert Demo">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Font Awesome icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/font-awesome@4/css/font-awesome.min.css" />

  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/animate.css@4/animate.min.css" />

  <button class="rounded-md px-3 border py-2 text-black" onclick="demo1()">Info</button>
  <button class="rounded-md px-3 border py-2 text-black" onclick="demo2()">With Icon</button>
  <button class="rounded-md px-3 border py-2 text-black" onclick="demo3()">OOPS</button>
  <button class="rounded-md px-3 border py-2 text-black" onclick="demo4()">3 Buttons</button>
  <button class="rounded-md px-3 border py-2 text-black" onclick="demo5()">Auto Close</button>
  <button class="rounded-md px-3 border py-2 text-black" onclick="demo6()">Confirm</button>

  <script>
    function demo1() {
      Swal.fire("SweetAlert2 is working!");
    }
    function demo2() {
      Swal.fire({
        title: "The Internet?",
        text: "That thing is still around?",
        icon: "question"
      });
    }
    function demo3() {
      Swal.fire({
        icon: "error",
        title: "Oops...",
        text: "Something went wrong!",
        footer: '<a href="#">Why do I have this issue?</a>'
      });
    }
    function demo4() {
      Swal.fire({
        title: "Do you want to save the changes?",
        showDenyButton: true,
        showCancelButton: true,
        confirmButtonText: "Save",
        denyButtonText: `Don't save`
      }).then((result) => {
        /* Read more about isConfirmed, isDenied below */
        if (result.isConfirmed) {
          Swal.fire("Saved!", "", "success");
        } else if (result.isDenied) {
          Swal.fire("Changes are not saved", "", "info");
        }
      });
    }
    function demo5() {
      Swal.fire({
        position: "top-end",
        icon: "success",
        title: "Your work has been saved",
        showConfirmButton: false,
        timer: 1500
      });
    }
    function demo6() {
      Swal.fire({
        title: "Are you sure?",
        text: "You won't be able to revert this!",
        icon: "warning",
        showCancelButton: true,
        confirmButtonColor: "#3085d6",
        cancelButtonColor: "#d33",
        confirmButtonText: "Yes, delete it!"
      }).then((result) => {
        if (result.isConfirmed) {
          Swal.fire({
            title: "Deleted!",
            text: "Your file has been deleted.",
            icon: "success"
          });
        }
      });
    }
  </script>
</x-layouts.app>
