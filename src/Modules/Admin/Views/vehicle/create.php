<?php require __DIR__ . '/../Layouts/header.php'; ?>
<?php require __DIR__ . '/../Layouts/sidebar.php'; ?>

<!-- Interact.js -->
<script src="https://cdn.jsdelivr.net/npm/interactjs/dist/interact.min.js"></script>

<style>
    #seat-container {
        width: 100%;
        height: 500px;
        background-color: #f0f3f6;
        border: 2px dashed #dde2e7;
        position: relative;
        overflow: hidden;
        margin-bottom: 20px;
    }
    .seat-box {
        width: 50px;
        height: 50px;
        background-color: #6777ef;
        color: white;
        border-radius: 5px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: absolute;
        touch-action: none;
        user-select: none;
        cursor: grab;
        font-weight: bold;
    }
    .seat-driver {
        background-color: #3f4756;
        border: 2px solid #000;
    }
    .seat-controls {
        margin-bottom: 15px;
    }
</style>

<div class="main-content">
  <section class="section">
    <div class="section-header">
      <h1>Tambah Kendaraan Baru</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/vehicles">Kendaraan</a></div>
        <div class="breadcrumb-item">Tambah</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Form Kendaraan & Layout Kursi</h4>
            </div>
            <div class="card-body">
              <form action="/admin/vehicles/store" method="POST" id="vehicleForm">
                
                <!-- Basic Info -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Plat Nomor</label>
                        <input type="text" class="form-control" name="plate_number" required placeholder="D 1234 ABC">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Tipe Kendaraan</label>
                        <select class="form-control" name="type" required>
                            <option value="Hiace Premiere">Hiace Premiere</option>
                            <option value="Hiace Commuter">Hiace Commuter</option>
                            <option value="Elf Long">Elf Long</option>
                            <option value="Bus Medium">Bus Medium</option>
                        </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Kapasitas Kursi</label>
                        <input type="number" class="form-control" name="capacity" id="capacity" required value="10" min="1">
                        </div>
                    </div>
                    <div class="col-md-4">
                         <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status">
                                <option value="active">Active</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <hr>
                
                <!-- Seat Layout Editor -->
                <h5>Layout Kursi (Drag & Drop)</h5>
                <p class="text-muted">Geser kotak kursi untuk mengatur posisi. Klik 'Generate Default' untuk reset.</p>
                
                <div class="seat-controls">
                    <button type="button" class="btn btn-info" onclick="generateDefaultLayout()">Generate Default Grid</button>
                    <button type="button" class="btn btn-warning" onclick="clearLayout()">Clear Layout</button>
                </div>

                <div id="seat-container">
                    <!-- Seats will be injected here -->
                    <div class="seat-box seat-driver" style="left: 20px; top: 20px;" data-x="20" data-y="20">Sopir</div>
                </div>
                
                <!-- Hidden Input for JSON -->
                <input type="hidden" name="seat_layout" id="seat_layout_input">

                <div class="form-group text-right">
                  <a href="/admin/vehicles" class="btn btn-secondary mr-2">Batal</a>
                  <button type="submit" class="btn btn-primary">Simpan Kendaraan</button>
                </div>

              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php require __DIR__ . '/../Layouts/footer.php'; ?>

<script>
let seats = [];
const container = document.getElementById('seat-container');
const capacityInput = document.getElementById('capacity');

// Initialize Draggable (Exclude Driver)
interact('.seat-box:not(.seat-driver)').draggable({
    modifiers: [
      interact.modifiers.restrictRect({
        restriction: 'parent',
        endOnly: true
      })
    ],
    listeners: {
      move (event) {
        var target = event.target;
        var x = (parseFloat(target.getAttribute('data-x')) || 0) + event.dx;
        var y = (parseFloat(target.getAttribute('data-y')) || 0) + event.dy;

        // translate the element
        target.style.transform = 'translate(' + x + 'px, ' + y + 'px)';

        // update the posiion attributes
        target.setAttribute('data-x', x);
        target.setAttribute('data-y', y);
      }
    }
});

function createSeatElement(id, label, x, y, isDriver = false) {
    const div = document.createElement('div');
    div.classList.add('seat-box');
    if(isDriver) {
        div.classList.add('seat-driver');
        // Driver is fixed, styling updates
        div.style.cursor = 'not-allowed';
    }
    div.innerText = label;
    div.style.left = '0px'; 
    div.style.top = '0px'; 
    // Set initial transform
    div.style.transform = `translate(${x}px, ${y}px)`;
    div.setAttribute('data-x', x);
    div.setAttribute('data-y', y);
    div.setAttribute('data-seat-id', id);
    return div;
}

function generateDefaultLayout() {
    container.innerHTML = '';
    
    // Container Dimensions
    const padding = 20;
    const gapX = 80;
    const gapY = 80;
    const cols = 3; 
    
    // 1. Add Driver (Front Right - Compact)
    // Position driver relative to the grid width, not container width
    // Grid covers 0..2 cols. Driver is effectively Col 3.
    const driverX = padding + (cols * gapX); 
    const driverY = padding;
    container.appendChild(createSeatElement('driver', 'Sopir', driverX, driverY, true));

    const capacity = parseInt(capacityInput.value) || 10;
    
    // Grid Settings
    const startY = 100; // Start passengers from Row 2

    for(let i=1; i<=capacity; i++) {
        let x, y;

        if (i === 1) {
            // Seat 1: Co-Pilot (Front Left)
            x = padding;
            y = padding;
        } else {
            // Seats 2+: Grid starting from Row 2
            let idx = i - 2;
            let col = idx % cols;
            let row = Math.floor(idx / cols);
            
            x = padding + (col * gapX);
            y = startY + (row * gapY);
        }

        container.appendChild(createSeatElement(i, i, x, y));
    }
}

function clearLayout() {
    container.innerHTML = '';
    // Re-add Driver (Compact)
    const padding = 20;
    const gapX = 80;
    const cols = 3;
    const driverX = padding + (cols * gapX);
    container.appendChild(createSeatElement('driver', 'Sopir', driverX, 20, true));
}

// On Submit, serialize positions
document.getElementById('vehicleForm').addEventListener('submit', function(e) {
    const seatElements = document.querySelectorAll('.seat-box');
    let layoutData = [];

    seatElements.forEach(el => {
        if(el.classList.contains('seat-driver')) return; // Skip driver for booking capacity?

        let x = parseFloat(el.getAttribute('data-x')) || 0;
        let y = parseFloat(el.getAttribute('data-y')) || 0;
        let id = el.getAttribute('data-seat-id');

        layoutData.push({
            seat_number: id,
            x: x,
            y: y
        });
    });

    document.getElementById('seat_layout_input').value = JSON.stringify(layoutData);
});

// Init default on load
generateDefaultLayout();

</script>
