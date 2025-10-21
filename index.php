<?php 
session_start();
if (empty($_SESSION['ticket'])) {
    header("Location: sign-up.php");
    exit();
}
 ?> 
<!DOCTYPE html> 
<html lang="en"> 
<head> 
  <meta charset="UTF-8" /> 
  <meta name="viewport" content="width=device-width, initial-scale=1.0" /> 
  <title>Instagram Clone</title> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" /> 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script> 
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" /> 
  <style> 
    * { 
      padding: 0; 
      margin: 0; 
      box-sizing: border-box; 
    } 
    body { 
      background-color: white; 
      color: black; 
      overflow-x: hidden !important; 
    } 
    .sidebar { 
      position: fixed; 
      top: 0; 
      left: 0; 
      height: 100vh; 
      width: 220px; 
      background-color: white; 
      border-right: 1px solid #ccc; 
      padding-top: 20px; 
      z-index: 1000; 
    } 
    .sidebar .nav-link { 
      color: black; 
      font-size: 18px; 
      margin: 5px 0; 
      display: flex; 
      gap: 1rem; 
      text-decoration: none; 
      padding: 8px 15px; 
      align-items: center; 
    } 
    .sidebar .nav-link:hover { 
      background-color: #f0f0f0; 
      border-radius: 8px; 
    } 
    .sidebar .dropdown-toggle::after { 
      display: none !important; 
    } 
    .sidebar .nav-link.dropdown a { 
      display: flex; 
      align-items: center; 
      gap: 1rem; 
    } 
    .content { 
      margin-left: 220px; 
      padding: 20px; 
    } 
    .story-container { 
      display: flex; 
      gap: 15px; 
      overflow-x: auto; 
      padding: 15px 0; 
    } 
    .story { 
      width: 70px; 
      text-align: center; 
    } 
    .story img { 
      width: 60px; 
      height: 60px; 
      border-radius: 50%; 
      border: 2px solid #f300b4; 
      object-fit: cover; 
    } 
    .post { 
      background-color: #ffffff; 
      border: 1px solid #ccc; 
      border-radius: 10px; 
      padding: 15px; 
      margin-bottom: 30px; 
    } 
    .post img { 
      width: 100%; 
      border-radius: 10px; 
      object-fit: cover; 
    } 
    .username { 
      font-weight: bold; 
      color: black; 
    } 
    .action-icons i { 
      font-size: 22px; 
      margin-right: 15px; 
      cursor: pointer; 
      color: black; 
    } 
    .caption, 
    .likes, 
    .timestamp { 
      margin-top: 10px; 
      font-size: 14px; 
      color: black; 
    } 
    .hours-ago { 
      font-size: 14px; 
      color: black; 
    } 
    .section-comment::placeholder { 
      color: #666; 
      font-size: 12px; 
    } 
    .comment-section { 
      position: relative; 
    } 
    .section-comment { 
      padding-right: 40px; /* Space for the icon */ 
    } 
    .comment-section .bi-send { 
      position: absolute; 
      right: 10px; 
      top: 50%; 
      transform: translateY(-50%); 
      font-size: 18px; 
      color: #0095f6; /* Instagram's blue color for the send icon */ 
      cursor: pointer; 
    } 
    .overlay { 
      display: none; 
      position: fixed; 
      top: 0; 
      left: 0; 
      width: 100%; 
      height: 100%; 
      background-color: rgba(0, 0, 0, 0.85); 
      z-index: 9999; 
    } 
    .overlay.d-flex { 
      display: flex !important; 
    } 
    .overlay .modal-content { 
      max-width: 900px; 
      margin: 50px auto; 
      background: #ffffff; 
      border-radius: 10px; 
      padding: 0; 
      color: black; 
      position: relative; 
      width: 90%; 
      display: flex; 
      overflow: hidden; 
    } 
    .modal-image { 
      width: 50%; 
      height: 100%; 
    } 
    .modal-image img { 
      width: 100%; 
      height: 100%; 
      object-fit: cover; 
    } 
    .modal-comments { 
      width: 50%; 
      padding: 20px; 
      display: flex; 
      flex-direction: column; 
    } 
    .modal-comments .comments-area { 
      flex-grow: 1; 
      overflow-y: auto; 
      color: black; 
    } 
    .close-overlay { 
      position: absolute; 
      top: 10px; 
      right: 15px; 
      background: transparent; 
      color: black; 
      font-size: 28px; 
      border: none; 
      cursor: pointer; 
    } 
    .dropdown-menu { 
      background-color: #f8f9fa; 
      border: none; 
      color: black; 
    } 
    .dropdown-item { 
      color: black; 
      font-size: 16px; 
      padding: 10px 20px; 
    } 
    .dropdown-item:hover { 
      background-color: #e9ecef; 
      color: black; 
    } 
    .audio-section, .comment-section input, .pic-user h5, .pic-user p { 
      color: black; 
    } 
    .model-display { 
      height: 100vh; 
      width: 100vw; 
      background-color: rgba(0,0,0,0.6); 
      opacity: 0; 
      pointer-events: none; 
      transition: opacity 0.3s ease; 
      position: fixed; 
      top: 0; 
      left: 0; 
      z-index: 1050; 
    } 
    .model-display.show { 
      opacity: 1; 
      pointer-events: auto; 
    } 
    .main-image { 
      border-radius: 20px; 
      object-fit: contain; 
      width: 100%; 
      height: 100%; 
      display: block; 
    } 
    .modal-box { 
      width: 650px; 
      max-width: 90vw; 
      height: 600px; 
      max-height: 95vh; 
      display: flex; 
      flex-direction: column; 
      border-radius: 20px; 
      padding: 0; 
      transform: scale(0.9); 
      transition: transform 0.3s ease; 
      background-color: white; 
    } 
    .model-display.show .modal-box { 
      transform: scale(1); 
    } 
    
    /* Mobile Navigation */
    .mobile-nav {
      display: none;
      position: fixed;
      bottom: 0;
      left: 0;
      width: 100%;
      background-color: white;
      border-top: 1px solid #ccc;
      padding: 10px 0;
      z-index: 1000;
    }
    .mobile-nav .nav-icons {
      display: flex;
      justify-content: space-around;
      align-items: center;
    }
    .mobile-nav .nav-icons a {
      color: black;
      font-size: 22px;
      text-decoration: none;
    }
    .mobile-nav .nav-icons .profile-icon {
      width: 24px;
      height: 24px;
      border-radius: 50%;
      overflow: hidden;
    }
    .mobile-nav .nav-icons .profile-icon img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }
    
    /* Responsive adjustments */
    @media (max-width: 992px) {
      .content {
        margin-left: 0;
        padding-bottom: 70px; /* Space for mobile nav */
      }
      .col-lg-5.mx-auto {
        width: 100% !important;
        max-width: 600px;
        margin: 0 auto;
      }
      .col-lg-4 {
        display: none;
      }
    }
    
    @media (max-width: 768px) {
      .sidebar { 
        display: none; 
      } 
      .content { 
        margin-left: 0; 
        padding: 10px; 
      } 
      .overlay .modal-content { 
        flex-direction: column; 
      } 
      .modal-image, .modal-comments { 
        width: 100% !important; 
      } 
      .modal-image img { 
        height: 300px; 
      } 
      .modal-box { 
        width: 95vw; 
        height: 95vh; 
      }
      .mobile-nav {
        display: block;
      }
      .post img {
        height: auto;
      }
    }
    
    @media (max-width: 576px) {
      .content {
        padding: 10px 5px;
      }
      .post {
        padding: 10px;
        margin-bottom: 20px;
      }
      .story-container {
        gap: 10px;
      }
      .story {
        width: 60px;
      }
      .story img {
        width: 50px;
        height: 50px;
      }
    }
    
    .dropdown-toggle::after { 
      content: none !important; 
    } 
  </style> 
</head> 
<body> 
  <div class="sidebar d-flex flex-column px-3"> 
    <img src="https://www.logo.wine/a/logo/Instagram/Instagram-Wordmark-Logo.wine.svg" width="104px" height="110px" alt="Instagram Image" /> 
    <a href="./index.php" class="nav-link"><i class="bi bi-house-door"></i> Home</a> 
    <a href="#" class="nav-link"><i class="bi bi-search"></i> Search</a> 
    <a href="#" class="nav-link"><i class="bi bi-compass"></i> Explore</a> 
    <a href="#" class="nav-link"><i class="bi bi-play-btn"></i> Reels</a> 
    <a href="#" class="nav-link"><i class="bi bi-chat"></i> Messages</a> 
    <a href="#" class="nav-link"><i class="bi bi-heart"></i> Notifications</a> 
    <a href="#" id="createPostBtn" class="nav-link"><i class="bi bi-plus-square" style="font-size: 18px;"></i> Create</a> 
    <a href="#" class="nav-link"><i class="bi bi-person-circle"></i> Profile</a> 
    <a href="#" class="nav-link"><i class="bi bi-stars"></i> Meta AI</a> 
    <a href="#" class="nav-link"><i class="bi bi-threads"></i> Threads</a> 
    <div class="nav-link dropdown"> 
      <a class="dropdown-toggle text-decoration-none" href="#" id="moreDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="color: black;"> 
        <i class="bi bi-list"></i> More 
      </a> 
      <ul class="dropdown-menu" aria-labelledby="moreDropdown"> 
        <li><a class="dropdown-item" href="#">Your Activity</a></li> 
        <li><a class="dropdown-item" href="#">Saved</a></li> 
        <li><a class="dropdown-item" href="#">Switch appearance</a></li> 
        <li><a class="dropdown-item" href="#">Report a problem</a></li> 
        <li><a class="dropdown-item" href="#">Switch accounts</a></li> 
        <li><a class="dropdown-item logout text-danger" href="./Log-out.php">Log out</a></li> 
      </ul> 
    </div> 
  </div> 
  
  <!-- Mobile Navigation -->
  <div class="mobile-nav">
    <div class="nav-icons">
      <a href="./index.php"><i class="bi bi-house-door"></i></a>
      <a href="#"><i class="bi bi-search"></i></a>
      <a href="#"><i class="bi bi-compass"></i></a>
      <a href="#"><i class="bi bi-play-btn"></i></a>
      <a href="#" id="mobileCreatePostBtn"><i class="bi bi-plus-square"></i></a>
      <a href="#" class="profile-icon">
        <img src="https://images.pexels.com/photos/1704488/pexels-photo-1704488.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=500" alt="Profile">
      </a>
    </div>
  </div>
  
  <div class="content container-fluid"> 
    <div class="row"> 
      <div class="col-lg-5 mx-auto"> 
        <div class="story-container"> 
          <div class="story"><img src="https://i.pravatar.cc/60?img=1" alt="Story" /><small class="text-black">alizeh</small></div> 
          <div class="story"><img src="https://i.pravatar.cc/60?img=2" alt="Story" /><small class="text-black">bilal</small></div> 
          <div class="story"><img src="https://i.pravatar.cc/60?img=3" alt="Story" /><small class="text-black">diljit</small></div> 
        </div> 
        <div class="post"> 
          <div class="d-flex align-items-center justify-content-between w-100"> 
            <div class="d-flex align-items-center"> 
              <img src="https://i.pravatar.cc/40?img=3" class="rounded-circle me-2" alt="" style="width: 50px; height: 50px;" /> 
              <div> 
                <span class="username">diljitdosanjh <i class="bi bi-patch-check-fill text-primary"></i></span><br /> 
                <p class="audio-section mb-0">Original audio . 14h</p> 
              </div> 
            </div> 
            <div class="dropdown"> 
              <i class="bi bi-three-dots text-black fs-5 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" role="button"></i> 
              <ul class="dropdown-menu"> 
                <li><a class="dropdown-item" href="#">Delete post</a></li> 
                <li><a class="dropdown-item" href="#">Edit caption</a></li> 
                <li><a class="dropdown-item" href="#">Hide like count</a></li> 
                <li><a class="dropdown-item" href="#">Turn off commenting</a></li> 
              </ul> 
            </div> 
          </div> 
          <img class="object-fit-cover pt-1" src="https://m.media-amazon.com/images/M/MV5BMTU5ODg1NzQwM15BMl5BanBnXkFtZTgwMDU4ODEzOTE@.V1.jpg" height="600px" alt="Post Image" /> 
          <div class="action-icons mt-2"> 
            <i class="bi bi-heart"></i> 
            <i class="bi bi-chat comment-icon"></i> 
            <i class="bi bi-send"></i> 
            <i class="bi bi-bookmark float-end"></i> 
          </div> 
          <div class="likes">5,231 likes</div> 
          <div class="caption"><span class="username">diljitdosanjh</span> Loving the vibes 🌟</div> 
          <div class="text-black hours-ago">14 HOURS AGO</div> 
          <div class="comment-section"> 
            <div class="position-relative"> 
              <input type="text" class="section-comment form-control bg-light text-black border-0 mt-3 form-control-sm" placeholder="Add your caption...." /> 
              <i class="bi bi-send"></i> 
            </div> 
          </div> 
        </div> 
        <div class="post"> 
          <div class="d-flex align-items-center justify-content-between w-100"> 
            <div class="d-flex align-items-center"> 
              <img src="https://i.pravatar.cc/40?img=4" class="rounded-circle me-2" alt="" style="width: 50px; height: 50px;" /> 
              <div> 
                <span class="username">user2 <i class="bi bi-patch-check-fill text-primary"></i></span><br /> 
                <p class="audio-section mb-0">Original audio . 2d</p> 
              </div> 
            </div> 
            <div class="dropdown"> 
              <i class="bi bi-three-dots text-black fs-5 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" role="button"></i> 
              <ul class="dropdown-menu"> 
                <li><a class="dropdown-item" href="#">Delete post</a></li> 
                <li><a class="dropdown-item" href="#">Edit caption</a></li> 
                <li><a class="dropdown-item" href="#">Hide like count</a></li> 
                <li><a class="dropdown-item" href="#">Turn off commenting</a></li> 
              </ul> 
            </div> 
          </div> 
          <img class="object-fit-cover pt-1" src="https://images.pexels.com/photos/302743/pexels-photo-302743.jpeg" height="600px" alt="Post Image" /> 
          <div class="action-icons mt-2"> 
            <i class="bi bi-heart"></i> 
            <i class="bi bi-chat comment-icon"></i> 
            <i class="bi bi-send"></i> 
            <i class="bi bi-bookmark float-end"></i> 
          </div> 
          <div class="likes">3,456 likes</div> 
          <div class="caption"><span class="username">user2</span> Beautiful scenery! 🏞️</div> 
          <div class="text-black hours-ago">2 DAYS AGO</div> 
          <div class="comment-section"> 
            <div class="position-relative"> 
              <input type="text" class="section-comment form-control bg-light text-black border-0 mt-3 form-control-sm" placeholder="Add your caption...." /> 
              <i class="bi bi-send"></i> 
            </div> 
          </div> 
        </div> 
        <div class="post"> 
          <div class="d-flex align-items-center justify-content-between w-100"> 
            <div class="d-flex align-items-center"> 
              <img src="https://i.pravatar.cc/40?img=5" class="rounded-circle me-2" alt="" style="width: 50px; height: 50px;" /> 
              <div> 
                <span class="username">user3</span><br /> 
                <p class="audio-section mb-0">1w</p> 
              </div> 
            </div> 
            <div class="dropdown"> 
              <i class="bi bi-three-dots text-black fs-5 dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false" role="button"></i> 
              <ul class="dropdown-menu"> 
                <li><a class="dropdown-item" href="#">Delete post</a></li> 
                <li><a class="dropdown-item" href="#">Edit caption</a></li> 
                <li><a class="dropdown-item" href="#">Hide like count</a></li> 
                <li><a class="dropdown-item" href="#">Turn off commenting</a></li> 
              </ul> 
            </div> 
          </div> 
          <img class="object-fit-cover pt-1" src="https://images.pexels.com/photos/1108099/pexels-photo-1108099.jpeg" height="600px" alt="Post Image" /> 
          <div class="action-icons mt-2"> 
            <i class="bi bi-heart"></i> 
            <i class="bi bi-chat comment-icon"></i> 
            <i class="bi bi-send"></i> 
            <i class="bi bi-bookmark float-end"></i> 
          </div> 
          <div class="likes">1,234 likes</div> 
          <div class="caption"><span class="username">user3</span> Cute puppy! 🐶</div> 
          <div class="text-black hours-ago">1 WEEK AGO</div> 
          <div class="comment-section"> 
            <div class="position-relative"> 
              <input type="text" class="section-comment form-control bg-light text-black border-0 mt-3 form-control-sm" placeholder="Add your caption...." /> 
              <i class="bi bi-send"></i> 
            </div> 
          </div> 
        </div> 
      </div> 
      <div class="col-lg-4" style="box-shadow: 0 4px 12px rgba(255, 140, 0, 0.2);"> 
        <div class="pic-user mt-3 shadow-sm p-2 rounded d-flex align-items-center gap-2"> 
          <img class="rounded-pill" src="https://images.pexels.com/photos/1704488/pexels-photo-1704488.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=500" width="65" height="65" alt="Profile image" style="object-fit: cover;"> 
          <div class="d-flex flex-column justify-content-center" style="line-height: 1;"> 
            <h5 class="mb-0 text-black" style="font-size: 1.5rem;"> 
              <?php echo htmlspecialchars($_SESSION['ticket'] ?? 'Guest'); ?> 
            </h5> 
            <p class="mb-0 text-sm text-black" style="font-size: 0.875rem; line-height: 1rem;"> 
              <?php echo htmlspecialchars($_SESSION['Profile'] ?? 'No profile'); ?> 
            </p> 
          </div> 
        </div> 
      </div> 
    </div> 
  </div> 
  <div class="overlay d-none justify-content-center align-items-center"> 
    <div class="modal-content"> 
      <button class="close-overlay">&times;</button> 
      <div class="modal-image"> 
        <img src="https://m.media-amazon.com/images/M/MV5BMTU5ODg1NzQwM15BMl5BanBnXkFtZTgwMDU4ODEzOTE@.V1.jpg" alt="Post Image" /> 
      </div> 
      <div class="modal-comments"> 
        <div class="comments-area"> 
        </div> 
      </div> 
    </div> 
  </div> 
  <div class="model-display min-vh-100 position-fixed top-0 start-0 w-100 h-100 position-relative" id="customModal" style="z-index: 1050;"> 
    <i class="bi bi-x-lg position-absolute text-white" id="closeModalBtn" style="top: 20px; right: 40px; cursor: pointer; font-size: 24px;"></i> 
    <div class="d-flex main justify-content-center align-items-center h-100"> 
      <div class="bg-white photo shadow modal-box"> 
        <img src="" class="main-image" alt="Selected Image" style="object-fit: contain; width: 100%; height: 100%; display: none;" /> 
        <div class="drag-photos"> 
          <div class="modal-header border-bottom w-100 py-3"> 
            <h5 class="mb-0 fw-semibold w-100 text-center">Create new post</h5> 
          </div> 
          <div class="modal-body text-center flex-grow-1 d-flex flex-column justify-content-center align-items-center"> 
            <img src="https://img.icons8.com/ios/100/000000/image.png" alt="Upload" style="width: 60px;"> 
            <p class="mt-3 mb-3">Drag photos and videos here</p> 
            <form action=""> 
              <input type="file" class="d-none" name="image" id="image" accept="image/*"> 
              <label for="image" class="btn btn-primary">Select From Computer</label> 
            </form> 
          </div> 
        </div> 
        <div class="edit-screen d-none"> 
          <div class="modal-header border-bottom w-100 py-3"> 
            <i class="bi bi-arrow-left back-btn" style="font-size: 24px; cursor: pointer; position: absolute; left: 20px; top: 10px;"></i> 
            <h5 class="mb-0 fw-semibold w-100 text-center">New post</h5> 
            <button class="btn btn-primary share-btn" style="position: absolute; top: 10px; right: 20px;">Share</button> 
          </div> 
          <div class="modal-body d-flex flex-column"> 
            <img src="" class="main-image-edit" alt="Selected Image" style="object-fit: contain; width: 100%; height: 70%; border: 2px solid #dbdbdb; margin: auto;"> 
            <input type="text" class="form-control mt-3 caption-input" placeholder="Write a caption..." style="border: none; border-bottom: 1px solid #dbdbdb; border-radius: 0; padding: 10px;"> 
          </div> 
        </div> 
      </div> 
    </div> 
  </div> 
  <script> 
    document.addEventListener('DOMContentLoaded', () => { 
      const commentIcons = document.querySelectorAll('.comment-icon'); 
      const overlay = document.querySelector('.overlay'); 
      const closeOverlayBtn = document.querySelector('.close-overlay'); 
      const createPostBtn = document.getElementById('createPostBtn'); 
      const mobileCreatePostBtn = document.getElementById('mobileCreatePostBtn');
      const closeModalBtn = document.getElementById('closeModalBtn'); 
      const fileInput = document.getElementById('image'); 
      const dragPhotos = document.querySelector('.drag-photos'); 
      const mainImage = document.querySelector('.main-image'); 
      const modal = document.getElementById('customModal'); 
      const modalBox = document.querySelector('.modal-box'); 
      const editScreen = document.querySelector('.edit-screen'); 
      const mainImageEdit = document.querySelector('.main-image-edit'); 
      const captionInput = document.querySelector('.caption-input'); 

      // Open modal 
      createPostBtn.addEventListener('click', (e) => { 
        e.preventDefault(); 
        modal.classList.add('show'); 
        dragPhotos.classList.remove('d-none'); 
        editScreen.classList.add('d-none'); 
        mainImage.style.display = 'none'; 
        mainImage.src = ''; 
        mainImageEdit.src = ''; 
        captionInput.value = ''; 
        fileInput.value = ''; 
        removeButtons(); 
      }); 
      
      // Mobile create post button
      mobileCreatePostBtn.addEventListener('click', (e) => {
        e.preventDefault();
        modal.classList.add('show');
        dragPhotos.classList.remove('d-none');
        editScreen.classList.add('d-none');
        mainImage.style.display = 'none';
        mainImage.src = '';
        mainImageEdit.src = '';
        captionInput.value = '';
        fileInput.value = '';
        removeButtons();
      });

      // Close modal 
      closeModalBtn.addEventListener('click', () => { 
        modal.classList.remove('show'); 
        dragPhotos.classList.remove('d-none'); 
        editScreen.classList.add('d-none'); 
        mainImage.style.display = 'none'; 
        mainImage.src = ''; 
        mainImageEdit.src = ''; 
        captionInput.value = ''; 
        fileInput.value = ''; 
        removeButtons(); 
      }); 

      // Handle file selection 
      fileInput.addEventListener('change', (event) => { 
        const file = event.target.files[0]; 
        if (file && file.type.startsWith('image/')) { 
          const reader = new FileReader(); 
          reader.onload = (e) => { 
            mainImageEdit.src = e.target.result; 
            mainImageEdit.style.display = 'block'; 
            dragPhotos.classList.add('d-none'); 
            editScreen.classList.remove('d-none'); 
            modal.classList.add('show'); 
            addButtons(); 
          }; 
          reader.onerror = () => alert('Failed to read the image file.'); 
          reader.readAsDataURL(file); 
        } else { 
          alert('Please select an image file (e.g., .jpg, .png).'); 
        } 
      }); 

      // Handle drag-and-drop 
      dragPhotos.addEventListener('dragover', (event) => { 
        event.preventDefault(); 
        dragPhotos.style.border = '2px dashed #007bff'; 
      }); 

      dragPhotos.addEventListener('dragleave', () => { 
        dragPhotos.style.border = ''; 
      }); 

      dragPhotos.addEventListener('drop', (event) => { 
        event.preventDefault(); 
        dragPhotos.style.border = ''; 
        const file = event.dataTransfer.files[0]; 
        if (file && file.type.startsWith('image/')) { 
          const reader = new FileReader(); 
          reader.onload = (e) => { 
            mainImageEdit.src = e.target.result; 
            mainImageEdit.style.display = 'block'; 
            dragPhotos.classList.add('d-none'); 
            editScreen.classList.remove('d-none'); 
            modal.classList.add('show'); 
            addButtons(); 
          }; 
          reader.onerror = () => alert('Failed to read the dropped image file.'); 
          reader.readAsDataURL(file); 
        } else { 
          alert('Please drop an image file (e.g., .jpg, .png).'); 
        } 
      }); 

      // Add back and share buttons 
      function addButtons() { 
        const backBtn = modalBox.querySelector('.back-btn') || document.createElement('i'); 
        if (!modalBox.querySelector('.back-btn')) { 
          backBtn.className = 'bi bi-arrow-left back-btn'; 
          backBtn.style.fontSize = '24px'; 
          backBtn.style.cursor = 'pointer'; 
          backBtn.style.position = 'absolute'; 
          backBtn.style.left = '20px'; 
          backBtn.style.top = '10px'; 
          backBtn.addEventListener('click', () => { 
            editScreen.classList.add('d-none'); 
            dragPhotos.classList.remove('d-none'); 
            mainImageEdit.src = ''; 
            captionInput.value = ''; 
            removeButtons(); 
          }); 
          modalBox.querySelector('.modal-header').appendChild(backBtn); 
        } 

        const shareBtn = modalBox.querySelector('.share-btn') || document.createElement('button'); 
        if (!modalBox.querySelector('.share-btn')) { 
          shareBtn.textContent = 'Share'; 
          shareBtn.className = 'btn btn-primary share-btn'; 
          shareBtn.style.position = 'absolute'; 
          shareBtn.style.top = '10px'; 
          shareBtn.style.right = '20px'; 
          shareBtn.addEventListener('click', () => { 
            const caption = captionInput.value.trim(); 
            if (caption || confirm('Share without caption?')) { 
              alert(`Post shared with caption: "${caption || 'No caption'}"`); 
              modal.classList.remove('show'); 
            } 
          }); 
          modalBox.querySelector('.modal-header').appendChild(shareBtn); 
        } 
      } 

      // Remove buttons 
      function removeButtons() { 
        const backBtn = modalBox.querySelector('.back-btn'); 
        const shareBtn = modalBox.querySelector('.share-btn'); 
        if (backBtn) backBtn.remove(); 
        if (shareBtn) shareBtn.remove(); 
      } 

      // Comment overlay functionality 
      commentIcons.forEach(icon => { 
        icon.addEventListener('click', () => { 
          overlay.classList.toggle('d-none'); 
          overlay.classList.toggle('d-flex'); 
          document.body.style.overflow = overlay.classList.contains('d-flex') ? 'hidden' : 'auto'; 
        }); 
      }); 

      closeOverlayBtn.addEventListener('click', () => { 
        overlay.classList.add('d-none'); 
        overlay.classList.remove('d-flex'); 
        document.body.style.overflow = 'auto'; 
      }); 
    }); 
  </script> 
</body> 
</html>