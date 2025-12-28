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
      <h1>Edit Kendaraan</h1>
      <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="/admin/vehicles">Kendaraan</a></div>
        <div class="breadcrumb-item">Edit</div>
      </div>
    </div>

    <div class="section-body">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h4>Form Edit Kendaraan</h4>
            </div>
            <div class="card-body">
              <form action="/admin/vehicles/update/<?= $vehicle['id'] ?>" method="POST" id="vehicleForm">
                
                <!-- Basic Info -->
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Plat Nomor</label>
                        <input type="text" class="form-control" name="plate_number" required value="<?= $vehicle['plate_number'] ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Tipe Kendaraan</label>
                        <select class="form-control" name="type" required>
                            <option value="Hiace Premiere" <?= $vehicle['type'] == 'Hiace Premiere' ? 'selected' : '' ?>>Hiace Premiere</option>
                            <option value="Hiace Commuter" <?= $vehicle['type'] == 'Hiace Commuter' ? 'selected' : '' ?>>Hiace Commuter</option>
                            <option value="Elf Long" <?= $vehicle['type'] == 'Elf Long' ? 'selected' : '' ?>>Elf Long</option>
                            <option value="Bus Medium" <?= $vehicle['type'] == 'Bus Medium' ? 'selected' : '' ?>>Bus Medium</option>
                        </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                        <label>Kapasitas Kursi</label>
                        <input type="number" class="form-control" name="capacity" id="capacity" required value="<?= $vehicle['capacity'] ?>" min="1">
                        </div>
                    </div>
                    <div class="col-md-4">
                         <div class="form-group">
                            <label>Status</label>
                            <select class="form-control" name="status">
                                <option value="active" <?= $vehicle['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="maintenance" <?= $vehicle['status'] == 'maintenance' ? 'selected' : '' ?>>Maintenance</option>
                                <option value="inactive" <?= $vehicle['status'] == 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <hr>
                
                <!-- Seat Layout Editor -->
                <h5>Layout Kursi (Drag & Drop)</h5>
                <p class="text-muted">Geser kotak kursi untuk mengatur posisi. Klik 'Generate Default' untuk reset layout.</p>
                
                <div class="seat-controls">
                    <button type="button" class="btn btn-info" onclick="generateDefaultLayout()">Reset to Default Grid</button>
                    <button type="button" class="btn btn-warning" onclick="clearLayout()">Clear Layout</button>
                </div>

                <div id="seat-container">
                    <!-- Seats will be injected here -->
                    <div class="seat-box seat-driver" style="left: 20px; top: 20px;" data-x="20" data-y="20">Sopir</div>
                </div>
                
                <!-- Hidden Input for JSON -->
                <input type="hidden" name="seat_layout" id="seat_layout_input" value='<?= $vehicle['seat_layout'] ?? '[]' ?>'>

                <div class="form-group text-right">
                  <a href="/admin/vehicles" class="btn btn-secondary mr-2">Batal</a>
                  <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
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
const existingLayout = <?= $vehicle['seat_layout'] ? $vehicle['seat_layout'] : '[]' ?>;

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

function loadLayout(layout) {
    container.innerHTML = '';
    
    // Determine if driver is in layout or needs adding
    // Usually driver is static, so we can just add it fresh or check if it exists in JSON
    // Ideally we force the driver position visually:
    const containerWidth = container.clientWidth;
    container.appendChild(createSeatElement('driver', 'Sopir', containerWidth - 80, 20, true));
    
    // Load seats
    layout.forEach(seat => {
        if(seat.seat_number !== 'driver') {
            container.appendChild(createSeatElement(seat.seat_number, seat.seat_number, seat.x, seat.y));
        }
    });
}

function generateDefaultLayout() {
    container.innerHTML = '';
    
    // Container Dimensions
    const padding = 20;
    const gapX = 80;
    const gapY = 80;
    const cols = 3; 
    
    // 1. Add Driver (Front Right - Compact)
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

// Init on load
if(existingLayout && existingLayout.length > 0) {
    loadLayout(existingLayout);
} else {
    generateDefaultLayout();
}

</script>
