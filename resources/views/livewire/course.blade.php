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
                          <h1 class="text-white">My Courses</h1>
                          <!-- Breadcrumb -->
                          <div class="d-flex justify-content-center">
                              <nav aria-label="breadcrumb">
                                  <ol class="breadcrumb breadcrumb-dark breadcrumb-dots mb-0">
                                      <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                                      <li class="breadcrumb-item active" aria-current="page">My Courses</li>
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
                                      <img src="{{ $avatar ?? asset('assets/images/avatar/01.jpg') }}"
                                          class="rounded-circle shadow-sm mb-2"
                                          width="90"
                                          height="90"
                                          style="object-fit: cover;">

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



                                      <a href="{{ route('profile') }}" wire:navigate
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

                      <!-- Main content START -->
                      <div class="col-xl-9">
                          <!-- Card START -->
                          <div class="card border bg-transparent rounded-3">
                              <!-- Card header START -->
                              <div class="card-header bg-transparent border-bottom">
                                  <h3 class="mb-0">My Courses List</h3>
                              </div>
                              <!-- Card header END -->

                              <!-- Card body START -->
                              <div class="card-body">


                                  <!-- Course list table START -->
                                  <div class="table-responsive border-0">
                                      <table class="table table-dark-gray align-middle p-4 mb-0 table-hover">
                                          <!-- Table head -->
                                          <thead>
                                              <tr>
                                                  <th scope="col" class="border-0 rounded-start">Course Title</th>

                                                  <th scope="col" class="border-0">Status</th>
                                                  <th scope="col" class="border-0">Duration</th>
                                                  <th scope="col" class="border-0">Purchase Date</th>
                                                  <th scope="col" class="border-0">Price</th>
                                                  <th scope="col" class="border-0 rounded-end">Action</th>
                                              </tr>
                                          </thead>

                                          <tbody>

                                              @forelse($courses as $course)
                                              <tr>

                                                  <!-- Course -->
                                                  <td>
                                                      <div class="d-flex align-items-center">

                                                          <div class="w-60px">
                                                              <img src="{{ $course->image ?? asset('assets/images/courses/4by3/01.jpg') }}"
                                                                  class="rounded" alt="">
                                                          </div>

                                                          <div class="mb-0 ms-2">
                                                              <h6>
                                                                  <a href="{{ route('course.show', $course->slug) }}">{{ $course->title }}</a>
                                                              </h6>

                                                              <div class="d-sm-flex">
                                                                  <p class="h6 fw-light mb-0 small me-3">
                                                                      <i class="fas fa-table text-orange me-2"></i>
                                                                      {{ $course->lectures_count ?? 0 }} lectures
                                                                  </p>
                                                              </div>
                                                          </div>

                                                      </div>
                                                  </td>



                                                  <!-- Status -->
                                                  <td>
                                                      <div class="badge bg-success bg-opacity-10 text-success">
                                                          Purchased
                                                      </div>
                                                  </td>
                                                  <!-- Duration -->
                                                  <td>{{ $course->course_hours ?? 'N/A' }} hrs</td>

                                                  <!-- Purchase Date -->
                                                  <td>{{ \Carbon\Carbon::parse($course->purchased_at)->format('d M, Y') }}</td>
                                                  <!-- Price -->
                                                  <td>₹{{ $course->price }}
                                                  </td>

                                                  <!-- Action -->
                                                  <td>
                                                      <a href="{{ route('course.show', $course->slug) }}"
                                                          class="btn btn-sm btn-success-soft btn-round me-1 mb-0">
                                                          <i class="fas fa-eye"></i>
                                                      </a>
                                                  </td>

                                              </tr>

                                              @empty

                                              <tr>
                                                  <td colspan="5" class="text-center py-4">
                                                      <div class="text-muted">
                                                          You have not purchased any courses yet.
                                                      </div>
                                                  </td>
                                              </tr>

                                              @endforelse

                                          </tbody>
                                      </table>
                                  </div>
                                  <!-- Course list table END -->

                                  <!-- Pagination START -->
                                  <div class="d-sm-flex justify-content-sm-between align-items-sm-center mt-4 mt-sm-3">

                                      <!-- Showing Text -->
                                      <p class="mb-0 text-center text-sm-start">
                                          @if ($courses->total() > 0)
                                          Showing {{ $courses->firstItem() }} to {{ $courses->lastItem() }}
                                          of {{ $courses->total() }} entries
                                          @else
                                          Showing 0 entries
                                          @endif
                                      </p>

                                      <!-- Pagination Links -->
                                      <nav class="d-flex justify-content-center mb-0" aria-label="navigation">
                                          {{ $courses->links() }}
                                      </nav>

                                  </div>
                                  <!-- Pagination END -->
                              </div>
                              <!-- Card body START -->
                          </div>
                          <!-- Card END -->
                      </div>
                      <!-- Main content END -->
                  </div>
              </div>
          </section>

      </main>
  </div>