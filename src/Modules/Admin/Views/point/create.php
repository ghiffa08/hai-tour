<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<!-- Leaflet Geocoder CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

<style>
    /* Stisla/Bootstrap 4 Select2 Theme Overrides */
    .select2-container .select2-selection--single {
        height: 42px !important;
        border: 1px solid #e4e6fc !important;
        border-radius: 5px !important;
        background-color: #fdfdff !important;
        display: flex;
        align-items: center;
        transition: all 0.3s;
    }
    
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 42px !important;
        padding-left: 15px !important;
        padding-right: 20px !important;
        color: #666 !important;
        width: 100%;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px !important;
        right: 5px !important;
    }

    /* Focus State - Stisla Primary Color */
    .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: #6777ef !important;
        box-shadow: 0 0 0 0.2rem rgba(103, 119, 239, .25) !important;
        outline: 0; 
    }

    /* Dropdown Styling */
    .select2-dropdown {
        border: 1px solid #e4e6fc !important;
        border-radius: 0 0 5px 5px !important;
        box-shadow: 0 4px 8px rgba(0,0,0,0.03);
    }

    /* Map Styling */
    #map { 
        height: 400px; 
        width: 100%; 
        border-radius: 5px;
        z-index: 1; /* Fix for Stisla sidebar overlapping issues if any */
        margin-bottom: 20px;
    }
</style>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Tambah Lokasi Shuttle</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/points">Points</a></div>
        <div class="breadcrumb-item">Tambah</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12 col-md-8">
          <div class="card">
            <div class="card-header">
              <h4>Form Lokasi Baru</h4>
            </div>
            <div class="card-body">
              <form action="/admin/points/store" method="POST">
                
                <div class="form-group">
                  <label>Nama Point / Pool</label>
                  <input type="text" class="form-control" name="name" required placeholder="Contoh: Pool Bandung Pasteur">
                </div>

                <!-- Wilayah API Section -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Provinsi</label>
                            <select class="form-control select2" name="province_code" id="province" required>
                                <option value="">Pilih Provinsi</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Kota / Kabupaten</label>
                            <select class="form-control select2" name="city_code" id="city" required disabled>
                                <option value="">Pilih Kota</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Kecamatan</label>
                            <select class="form-control select2" name="district_code" id="district" required disabled>
                                <option value="">Pilih Kecamatan</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Leaflet Map Section -->
                <div class="form-group">
                    <label>Pilih Lokasi pada Peta</label>
                    <div id="map"></div>
                    <small class="form-text text-muted">Geser marker untuk menentukan lokasi presisi (Titik Koordinat & Alamat Otomatis).</small>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                        <label>Latitude</label>
                        <input type="text" class="form-control" name="latitude" id="input-lat" placeholder="-6.xxxx" readonly>
                        </div>
                    </div>
                     <div class="col-md-6">
                        <div class="form-group">
                        <label>Longitude</label>
                        <input type="text" class="form-control" name="longitude" id="input-lng" placeholder="107.xxxx" readonly>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                  <label>Alamat Lengkap</label>
                  <textarea class="form-control h-24" name="full_address" id="input-address" required placeholder="Alamat akan terisi otomatis dari peta..."></textarea>
                </div>

                <div class="form-group text-right">
                  <a href="/admin/points" class="btn btn-secondary mr-2">Batal</a>
                  <button type="submit" class="btn btn-primary">Simpan Lokasi</button>
                </div>

              </form>
            </div>
          </div>
        </div>
        
        <div class="col-12 col-md-4">
             <div class="card card-warning">
                <div class="card-header">
                    <h4><i class="fas fa-map-marked-alt"></i> Integrasi Peta</h4>
                </div>
                <div class="card-body">
                    <p>Gunakan Peta Interaktif untuk memastikan driver dapat menemukan lokasi dengan mudah.</p>
                    <ul class="pl-3">
                        <li>Geser Pin untuk update posisi</li>
                        <li>Alamat otomatis terdeteksi</li>
                        <li>Wilayah administratif tetap wajib dipilih manual untuk filtering sistem.</li>
                    </ul>
                </div>
            </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<!-- Leaflet Geocoder JS -->
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>

<script>
$(document).ready(function() {
    // --- Select2 Initialization ---
    $('.select2').select2({
        width: '100%',
        placeholder: "Silahkan Pilih..."
    });

    // --- Leaflet Map Initialization ---
    // Default Center (Indonesia / Java)
    var mapCenter = [-6.914744, 107.609810]; // Bandung Default
    var map = L.map('map').setView(mapCenter, 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    var marker = L.marker(mapCenter, {draggable: true}).addTo(map);

    function updateInputs(lat, lng) {
        $('#input-lat').val(lat.toFixed(6));
        $('#input-lng').val(lng.toFixed(6));
        
        // Reverse Geocoding via Nominatim
        $.ajax({
            url: `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`,
            type: 'GET',
            headers: { 'Accept-Language': 'id' }, // Request Indonesian results
            success: function(data) {
                if(data && data.display_name) {
                    $('#input-address').val(data.display_name);
                }
            }
        });
    }

    // Initial update
    updateInputs(mapCenter[0], mapCenter[1]);

    // Map Click Event
    map.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateInputs(e.latlng.lat, e.latlng.lng);
        map.panTo(e.latlng);
    });

    // Marker Drag Event
    marker.on('dragend', function(e) {
        var position = marker.getLatLng();
        updateInputs(position.lat, position.lng);
        map.panTo(position);
    });

    // --- Add Search Control ---
    L.Control.geocoder({
        defaultMarkGeocode: false,
        placeholder: "Cari lokasi...",
        geocoder: L.Control.Geocoder.nominatim({
            geocodingQueryParams: { countrycodes: 'id' } // Limit search to Indonesia
        })
    })
    .on('markgeocode', function(e) {
        var latlng = e.geocode.center;
        marker.setLatLng(latlng);
        map.setView(latlng, 16);
        updateInputs(latlng.lat, latlng.lng);
    })
    .addTo(map);


    // --- Wilayah API Logic (Select2) ---
    // 1. Fetch Provinces
    $.ajax({
        url: '/admin/wilayah/provinces',
        type: 'GET',
        success: function(response) {
            let data = (typeof response === 'string') ? JSON.parse(response) : response;
            if(data.data) {
                let options = '<option value="">Pilih Provinsi</option>';
                data.data.forEach(function(item) {
                    options += `<option value="${item.code}">${item.name}</option>`;
                });
                $('#province').html(options).trigger('change');
            }
        },
        error: function(err) { console.error('Error fetching provinces', err); }
    });

    // 2. On Province Change -> Fetch Cities
    $('#province').on('change', function() {
        let provCode = $(this).val();
        $('#city').html('<option value="">Loading...</option>').prop('disabled', true).trigger('change');
        $('#district').html('<option value="">Pilih Kecamatan</option>').prop('disabled', true).trigger('change');

        if(provCode) {
            $.ajax({
                url: `/admin/wilayah/regencies?code=${provCode}`,
                type: 'GET',
                success: function(response) {
                     let data = (typeof response === 'string') ? JSON.parse(response) : response;
                     if(data.data) {
                        let options = '<option value="">Pilih Kota</option>';
                        data.data.forEach(function(item) {
                            options += `<option value="${item.code}">${item.name}</option>`;
                        });
                        $('#city').html(options).prop('disabled', false).trigger('change');
                    }
                }
            });
        }
    });

    // 3. On City Change -> Fetch Districts
    $('#city').on('change', function() {
        let cityCode = $(this).val();
        $('#district').html('<option value="">Loading...</option>').prop('disabled', true).trigger('change');

        if(cityCode && cityCode !== 'Loading...') {
            $.ajax({
                url: `/admin/wilayah/districts?code=${cityCode}`,
                type: 'GET',
                success: function(response) {
                     let data = (typeof response === 'string') ? JSON.parse(response) : response;
                     if(data.data) {
                        let options = '<option value="">Pilih Kecamatan</option>';
                        data.data.forEach(function(item) {
                            options += `<option value="${item.code}">${item.name}</option>`;
                        });
                        $('#district').html(options).prop('disabled', false).trigger('change');
                    }
                }
            });
        }
    });
});
</script>
