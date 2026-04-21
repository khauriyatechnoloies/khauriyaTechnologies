  @section('title', 'Profile- Khauriya Technologies ')

  <div>
      <main>

          <!-- =======================Page Banner START -->
          <section class="d-flex align-items-center position-relative"
              style="
        min-height: 350px;
        background: linear-gradient(
            rgba(0,0,0,0.35),
            rgba(0,0,0,0.35)
        ),
        url('assets/images/pattern/06.png') no-repeat center center;
        background-size: cover;
        color: #ffffff;
    ">
              <div class="container">
                  <div class="row">
                      <div class="col-12 text-center">
                          <!-- Title -->
                          <h1 class="text-white">Profile</h1>
                          <!-- Breadcrumb -->
                          <div class="d-flex justify-content-center">
                              <nav aria-label="breadcrumb">
                                  <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                      <li class="breadcrumb-item"><a href="#">Home</a></li>
                                      <li class="breadcrumb-item active" aria-current="page">Profile</li>
                                  </ol>
                              </nav>
                          </div>
                      </div>
                  </div>
              </div>
          </section>
          <!-- =======================Page Banner END -->



          <!-- ================= Content ================= -->
          <section class="pt-4">
              <div class="container">
                  <div class="row g-4">

                      <!-- Sidebar -->
                      <div class="col-xl-3">
                          <div class="card shadow-sm border-0">
                              <div class="card-body p-3">
                                  <!-- USER INFO -->
                                  <div class="text-center mb-3">
                                      <img src="{{ $avatar 
                                        ? asset('storage/' . $avatar) 
                                        : 'https://ui-avatars.com/api/?name=' . urlencode($name) }}"
                                          width="90"
                                          height="90"
                                          style="width:90px; height:90px; object-fit:cover; border-radius:50%;"
                                          class="shadow-sm mb-2">

                                      <h6 class="mb-0 fw-bold">{{ $name }}</h6>
                                      <small class="text-muted">{{ $email }}</small>
                                  </div>

                                  <hr>
                                  <div class="list-group list-group-flush">

                                      <!-- <a href="{{ route('dashboard') }}"
                                          class="list-group-item rounded mb-1 {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                          <i class="bi bi-grid me-2"></i> Dashboard
                                      </a> -->

                                      <a href="{{ route('my.courses') }}" wire:navigate
                                          class="list-group-item rounded mb-1 {{ request()->routeIs('my.courses') ? 'active' : '' }}">
                                          <i class="bi bi-book me-2"></i> My Courses
                                      </a>



                                      <a href="{{ route('profile') }} " wire:navigate
                                          class="list-group-item rounded mb-1 {{ request()->routeIs('profile') ? 'active' : '' }}">
                                          <i class="bi bi-person me-2"></i> Edit Profile
                                      </a>
                                      <!-- Sign Out Button -->
                                      <form method="POST" action="{{ route('logout') }}">
                                          @csrf
                                          <button type="submit"
                                              class="list-group-item rounded mb-1 text-start w-100 border-0 bg-danger text-white fw-bold"
                                              style="transition: background 0.2s;">
                                              <i class="bi bi-box-arrow-right me-2"></i> Sign Out
                                          </button>
                                      </form>

                                  </div>

                              </div>
                          </div>
                      </div>

                      <!-- Main -->
                      <div class="col-xl-9">

                          <div class="card shadow border-0">

                              <div class="card-header bg-white border-bottom">
                                  <h5 class="mb-0 fw-bold">Edit Profile</h5>
                              </div>

                              <div class="card-body">

                                  <!-- Flash -->
                                  @if (session()->has('message'))
                                  <div class="alert alert-success alert-dismissible fade show">
                                      {{ session('message') }}
                                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                  </div>
                                  @endif

                                  <form wire:submit.prevent="updateProfile"
                                      enctype="multipart/form-data"
                                      class="row g-4">

                                      <!-- Profile -->
                                      <div class="text-center mb-4">

                                          <label for="avatarUpload"
                                              style="cursor:pointer;position:relative;display:inline-block;">

                                              {{-- LIVE PREVIEW --}}
                                              <img
                                                  src="{{ $avatarFile
                ? $avatarFile->temporaryUrl()
                : ($avatar
                    ? asset('storage/' . $avatar)
                    : 'https://ui-avatars.com/api/?name=' . urlencode($name)) }}"
                                                  class="rounded-circle shadow"
                                                  width="120"
                                                  height="120"
                                                  style="object-fit:cover;">

                                              {{-- Overlay --}}
                                              <span style="
            position:absolute;
            bottom:0;
            left:0;
            right:0;
            background:rgba(0,0,0,0.6);
            color:#fff;
            font-size:12px;
            padding:5px;
            border-bottom-left-radius:50%;
            border-bottom-right-radius:50%;
        ">
                                                  Change Photo
                                              </span>

                                          </label>

                                          <input type="file"
                                              id="avatarUpload"
                                              wire:model="avatarFile"
                                              accept="image/png,image/jpeg,image/jpg"
                                              class="d-none">

                                          @error('avatarFile')
                                          <span class="text-danger small d-block mt-2">{{ $message }}</span>
                                          @enderror

                                      </div>
                                      <div class="col-12">
                                          <label class="form-label fw-semibold">Bio</label>
                                          <textarea class="form-control" rows="3"
                                              wire:model="bio"
                                              placeholder="Short introduction about yourself"></textarea>
                                      </div>
                                      <!-- Name -->
                                      <div class="col-md-6">
                                          <label class="form-label fw-semibold">Full name</label>
                                          <input type="text"
                                              class="form-control form-control-lg"
                                              wire:model="name"
                                              placeholder="Enter your name">
                                      </div>


                                      {{-- ✏️ EMAIL EDITABLE --}}
                                      <div class="col-md-6">
                                          <label class="form-label">Email</label>
                                          <input type="email"
                                              wire:model="email"
                                              class="form-control"
                                              placeholder="Enter email">
                                          @error('email')
                                          <span class="text-danger small">{{ $message }}</span>
                                          @enderror
                                      </div>
                                      {{-- 🔒 PHONE LOCKED --}}
                                      <div class="col-md-6">
                                          <label class="form-label">Phone Number</label>
                                          <input type="text"
                                              class="form-control"
                                              value="{{ auth()->user()->phone }}"
                                              readonly
                                              disabled>
                                      </div>
                                      {{-- RESUME UPLOAD --}}
                                      <div class="col-md-6">
                                          <label class="form-label fw-semibold">Resume (PDF/DOC)</label>

                                          <input type="file"
                                              wire:model="resumeFile"
                                              class="form-control">

                                          @error('resume')
                                          <span class="text-danger small">{{ $message }}</span>
                                          @enderror

                                          {{-- CURRENT RESUME --}}
                                          @if($resume_path)
                                          <div class="mt-2 d-flex gap-2 align-items-center">

                                              <a href="{{ asset('storage/'.$resume_path) }}"
                                                  target="_blank"
                                                  class="btn btn-sm btn-outline-primary">
                                                  👁 View Resume
                                              </a>

                                              <a href="{{ asset('storage/'.$resume_path) }}"
                                                  download
                                                  class="btn btn-sm btn-outline-success">
                                                  ⬇ Download
                                              </a>

                                          </div>
                                          @endif
                                      </div>
                                      <div class="col-md-6">
                                          <label class="form-label fw-semibold">Highest Qualification</label>
                                          <input type="text" class="form-control"
                                              wire:model="education"
                                              placeholder="B.Tech, BCA, MBA etc">
                                      </div>

                                      <div class="col-md-6">
                                          <label class="form-label fw-semibold">College Name</label>
                                          <input type="text" class="form-control"
                                              wire:model="college"
                                              placeholder="Your College Name">
                                      </div>

                                      <div class="col-md-6">
                                          <label class="form-label fw-semibold">Passing Year</label>
                                          <input type="text" class="form-control"
                                              wire:model="passing_year"
                                              placeholder="2023">
                                      </div>

                                      <!-- Submit -->
                                      <div class="col-12 text-end">
                                          <button type="submit" class="btn btn-primary px-4">
                                              <i class="bi bi-save me-1"></i> Save Changes
                                          </button>
                                      </div>

                                  </form>
                                  <hr class="my-4">

                                  <h6 class="fw-bold mb-3">Referral Program</h6>

                                  <div class="row g-3">

                                      <div class="col-md-12">
                                          <label class="form-label">Your Referral Code</label>
                                          <input type="text" class="form-control" value="{{ $referralCode }}" readonly>
                                      </div>

                                      <!-- <div class="col-md-6">
                                          <label class="form-label">Referral Link</label>
                                          @php
                                          $refLink = url('/register?ref=' . $referralCode);
                                          @endphp
                                          <input type="text" class="form-control" value="{{ $refLink }}" readonly>
                                      </div> -->

                                      <div class="col-md-4">
                                          <div class="border rounded p-3 text-center">
                                              <small>Total Referrals</small>
                                              <h6 class="fw-bold mb-0">{{ $totalReferrals }}</h6>
                                          </div>
                                      </div>

                                      <div class="col-md-4">
                                          <div class="border rounded p-3 text-center">
                                              <small>Total Earnings</small>
                                              <h6 class="fw-bold text-success mb-0">₹{{ $totalEarnings }}</h6>
                                          </div>
                                      </div>

                                      <!-- <div class="col-md-4">
                                          <a href="https://wa.me/?text={{ urlencode('Join using my referral link: ' . $refLink) }}"
                                              target="_blank"
                                              class="btn btn-success w-100 mt-4">
                                              <i class="bi bi-whatsapp me-1"></i> Share
                                          </a>
                                      </div> -->

                                  </div>

                              </div>
                          </div>

                      </div>

                  </div>
              </div>
          </section>

      </main>
  </div>