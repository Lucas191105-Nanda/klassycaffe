<!-- ***** Reservation Us Area Starts ***** -->
<section class="section" id="reservation">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 align-self-center">
        <div class="left-text-content">
          <div class="section-heading">
            <h6>Contact Us</h6>
            <h2>Here You Can Make A Reservation Or Just walkin to our cafe</h2>
          </div>
          <p>Donec pretium est orci, non vulputate arcu hendrerit a. Fusce a eleifend riqsie, namei sollicitudin urna diam, sed commodo purus porta ut.</p>
          <div class="row">
            <div class="col-lg-6">
              <div class="phone">
                <i class="fa fa-phone"></i>
                <h4>Phone Numbers</h4>
                <span><a href="#">080-090-0990</a><br><a href="#">080-090-0880</a></span>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="message">
                <i class="fa fa-envelope"></i>
                <h4>Emails</h4>
                <span><a href="#">hello@company.com</a><br><a href="#">info@company.com</a></span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="contact-form" style="max-height: 800px; overflow-y: auto; padding-right: 10px;">
          @auth
          <form id="contact" action="{{url('/reservation', Auth::id())}}" method="post">

            @csrf

            <div class="row">
              <div class="col-lg-12">
                <h4>Table Reservation</h4>
              </div>

              <div class="col-lg-12 col-sm-12">
                <select name="table_id" id="table_id" class="form-control" required>
                  <option value="">-- Select Table --</option>
                  @foreach($data4 as $table)
                  @if($table->is_available == 1)
                  <option value="{{ $table->id }}">{{ $table->table_name }}</option>
                  @endif
                  @endforeach
                </select>
              </div>

              <div class="col-lg-6 col-sm-12">
                <fieldset>
                  <input name="phone" type="text" id="phone" placeholder="Phone Number" required="">
                </fieldset>
              </div>
              <div class="col-md-6 col-sm-12">
                <input type="number" name="guest" placeholder="Number of Guest">
              </div>
              <div class="col-lg-6">
                <div id="filterDate2">
                  <div class="input-group date" data-date-format="dd/mm/yyyy">
                    <input name="date" id="date" type="text" class="form-control" placeholder="dd/mm/yyyy">
                    <div class="input-group-addon">
                      <span class="glyphicon glyphicon-th"></span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <input type="time" name="time">
              </div>
              <div id="menu-container" class="col-md-12">
                <div class="row menu-item mb-2">
                  <div class="col-md-5 col-sm-12">
                    <select name="menus[]" class="form-control" required>
                      <option value="">-- Select Menu --</option>
                      @foreach($data as $menu)
                      <option value="{{ $menu->id }}">{{ $menu->title }} - Rp {{ number_format($menu->price) }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="col-md-5 col-sm-12">
                    <input type="number" name="quantities[]" class="form-control" placeholder="Quantity" min="1" required>
                  </div>
                  <div class="col-md-2 col-sm-12">
                    <button type="button" class="btn btn-danger remove-btn">X</button>
                  </div>
                </div>
              </div>

              <div class="col-lg-12 mt-2">
                <button type="button" id="add-more" class="btn btn-danger mb-4">Add More</button>
              </div>

              <div class="col-lg-12">
                <fieldset>
                  <textarea name="message" rows="6" id="message" placeholder="Message" required=""></textarea>
                </fieldset>
              </div>
              <div class="col-lg-12">
                <fieldset>
                  <button type="submit" id="form-submit" class="main-button-icon">Make A Reservation</button>
                </fieldset>
              </div>
            </div>
          </form>
          @else
          <div class="alert alert-light border shadow-sm text-center py-4" style="border-color: #fb5849;">
            <h5 class="fw-bold text-dark mb-2">
              <i class="fa fa-lock me-2" style="color:#fb5849;"></i> Reservasi Tersedia untuk Pengguna yang Login
            </h5>
            <p class="mb-3 text-secondary">
              Untuk membuat reservasi meja dan memesan menu pilihan Anda, silakan login terlebih dahulu.
            </p>
            <a href="{{ route('login') }}" class="btn btn-sm px-4 py-2 text-white"
              style="background-color:#fb5849; border-radius:8px;">
              <i class="fa fa-sign-in me-1"></i> Login Sekarang
            </a>
          </div>

          @endauth
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('menu-container');
    const addMoreBtn = document.getElementById('add-more');

    // Template untuk item menu baru
    const menuTemplate = `
      <div class="row menu-item mb-2">
        <div class="col-md-5 col-sm-12">
          <select name="menus[]" class="form-control" required>
            <option value="">-- Select Menu --</option>
            @foreach($data as $menu)
            <option value="{{ $menu->id }}">{{ $menu->title }} - Rp {{ number_format($menu->price) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-5 col-sm-12">
          <input type="number" name="quantities[]" class="form-control" placeholder="Quantity" min="1" required>
        </div>
        <div class="col-md-2 col-sm-12">
          <button type="button" class="btn btn-danger remove-btn">X</button>
        </div>
      </div>
    `;

    addMoreBtn.addEventListener('click', () => {
      container.insertAdjacentHTML('beforeend', menuTemplate);
    });

    container.addEventListener('click', (e) => {
      if (e.target.classList.contains('remove-btn')) {
        // Hanya hapus jika ada lebih dari satu item
        if (container.querySelectorAll('.menu-item').length > 1) {
          e.target.closest('.menu-item').remove();
        }
      }
    });
  });
</script>


<!-- ***** Reservation Area Ends ***** -->