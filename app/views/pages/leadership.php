 <?php require __DIR__ . '/../layouts/header.php'; ?>
 <?php require __DIR__ . '/../layouts/navbar.php'; ?>

 <!-- ================= CONTENT ================= -->
 <div class="container py-5">
     <h1 class="fw-bold mt-2">LEADERSHIP</h1>

     <!-- ================= MANAGING DIRECTORS ================= -->
     <div class="section-title">MANAGING DIRECTORS</div>

     <!-- ================= Arnold ================= -->
     <div class="row justify-content-center g-4 mt-4">
         <!-- ARNOLD -->
         <div class="col-lg-4 col-md-6 d-flex justify-content-center">
             <div class="leader-card leader-card-lg">
                 <div class="leader-image" onclick="openLeader('arnold')">
                     <img
                         src="lib/leadership/managingOfficer (3).png"
                         alt="Arnold P. De Asis" />
                 </div>
                 <h5 class="leader-name">ARNOLD P. DE ASIS</h5>
                 <p class="leader-role">Managing Director</p>
             </div>
         </div>

         <!-- LEVY -->
         <div class="col-lg-4 col-md-6 d-flex justify-content-center">
             <div class="leader-card leader-card-lg">
                 <div class="leader-image" onclick="openLeader('levy')">
                     <img src="lib/leadership/chairman.png" alt="Levy V. Espiritu" />
                 </div>
                 <h5 class="leader-name">LEVY V. ESPIRITU</h5>
                 <p class="leader-role">Chairman and Chief Executive Officer</p>
             </div>
         </div>

         <!-- LILIT -->
         <div class="col-lg-4 col-md-6 d-flex justify-content-center">
             <div class="leader-card leader-card-lg">
                 <div class="leader-image" onclick="openLeader('lilit')">
                     <img
                         src="lib/leadership/managingOfficer (1).png"
                         alt="Lilit J. Tumbocon" />
                 </div>
                 <h5 class="leader-name">LILIT J. TUMBOCON</h5>
                 <p class="leader-role">Managing Director</p>
             </div>
         </div>
     </div>

     <!-- ================= EXECUTIVE COMMITTEE ================= -->
     <div class="py-5">
         <div class="section-title text-center mb-4">EXECUTIVE COMMITTEE</div>

         <div class="row justify-content-center g-4">
             <!-- PRESIDENT -->
             <div class="col-lg-4 col-md-6 d-flex justify-content-center">
                 <div class="leader-card leader-card-lg">
                     <div class="leader-image" onclick="openLeader('lesley')">
                         <img
                             src="lib/leadership/president.png"
                             alt="Lesley Espiritu-Villanueva" />
                     </div>
                     <h5 class="leader-name">LESLEY ESPIRITU-VILLANUEVA</h5>
                     <p class="leader-role">President</p>
                 </div>
             </div>

             <div class="col-lg-4 col-md-6 d-flex justify-content-center">
                 <div class="leader-card leader-card-lg">
                     <div class="leader-image" onclick="openLeader('joan')">
                         <img
                             src="lib/leadership/enginner head.png"
                             alt="Joan F. Lozada" />
                     </div>
                     <h5 class="leader-name">JOAN F. LOZADA</h5>
                     <p class="leader-role">Engineering Division Head</p>
                 </div>
             </div>
         </div>
     </div>

     <!-- ================= MANAGEMENT COMMITTEE ================= -->
     <div class="section-title mt-5">MANAGEMENT COMMITTEE</div>

     <div class="row text-center mt-4">
         <div class="col-md-4 mb-4">
             <div
                 class="placeholder clickable"
                 data-bs-toggle="modal"
                 data-bs-target="#leaderModal"
                 data-name="FIRST NAME LAST NAME"
                 data-position="Position"
                 data-image="images/default-avatar.png"
                 data-bio="Profile details will be updated soon.">
                 👤
             </div>
             <h6 class="name">FIRST NAME LAST NAME</h6>
             <p class="position">Position</p>
         </div>
     </div>
 </div>



 <!-- ================= MODAL ================= -->
 <div class="modal fade" id="leaderModal" tabindex="-1">
     <div class="modal-dialog modal-dialog-centered modal-lg">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="modalName"></h5>
                 <button
                     type="button"
                     class="btn-close"
                     data-bs-dismiss="modal"></button>
             </div>

             <div class="modal-body modal-body-scroll">
                 <div class="row align-items-start modal-content-row">
                     <!-- LEFT: IMAGE -->
                     <div class="col-md-4 text-center modal-image-col">
                         <img id="modalImage" class="modal-img" alt="Leader photo" />
                         <p id="modalPosition" class="modal-position mt-3"></p>
                     </div>

                     <!-- RIGHT: CONTENT -->
                     <div class="col-md-8 modal-text">
                         <p id="modalBio" class="modal-description"></p>

                         <ul id="modalAffiliations" class="modal-list"></ul>
                         <ul id="modalPrevious" class="modal-list"></ul>
                         <ul id="modalEducation" class="modal-list"></ul>
                         <ul id="modalAwards" class="modal-list"></ul>
                     </div>
                 </div>
             </div>
         </div>
     </div>
 </div>
 <?php require __DIR__ . '/../layouts/footer.php'; ?>