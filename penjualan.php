<?php
require 'config.php';
require_login();
$title='Penjualan';
require 'header.php';

// Ambil obat untuk dipilih
$obats = $mysqli->query("SELECT id,nama,harga_jual,stok FROM obat WHERE stok > 0 ORDER BY nama")->fetch_all(MYSQLI_ASSOC);

// Proses checkout
if(isset($_POST['checkout'])){
    $items = $_POST['items']; // JSON string
    $items = json_decode($items, true);
    $total = 0;
    foreach($items as $it) $total += $it['qty'] * $it['harga'];
    $diterima = (float)$_POST['diterima'];
    $kembalian = $diterima - $total;
    $nomor = 'TRX'.date('YmdHis');
    $kasir_id = $_SESSION['user']['id'];

    $stmt = $mysqli->prepare("INSERT INTO penjualan (nomor,total,diterima,kembalian,kasir_id) VALUES (?,?,?,?,?)");
    $stmt->bind_param('sdddi',$nomor,$total,$diterima,$kembalian,$kasir_id);
    $stmt->execute();
    $penjualan_id = $mysqli->insert_id;

    foreach($items as $it){
        $stmt = $mysqli->prepare("INSERT INTO penjualan_detail (penjualan_id,obat_id,qty,harga,subtotal) VALUES (?,?,?,?,?)");
        $subtotal = $it['qty'] * $it['harga'];
        $stmt->bind_param('iiidd',$penjualan_id,$it['id'],$it['qty'],$it['harga'],$subtotal);
        $stmt->execute();
        // update stok
        $mysqli->query("UPDATE obat SET stok = stok - ".(int)$it['qty']." WHERE id=".(int)$it['id']);
    }
    echo "<div class='alert alert-success'>Transaksi berhasil. Nomor: $nomor</div>";
}
?>

<h3>Transaksaun</h3>

<div class="row">
  <div class="col-md-5">
    <div class="card p-3">
      <h6>Aumenta Item</h6>
      <div class="mb-2">
        <select id="selectObat" class="form-select">
          <option value="">-- Hili Aimoruk --</option>
          <?php foreach($obats as $o): ?>
            <option value="<?php echo $o['id']; ?>" data-nama="<?php echo htmlspecialchars($o['nama']); ?>" data-harga="<?php echo $o['harga_jual']; ?>" data-stok="<?php echo $o['stok']; ?>">
              <?php echo htmlspecialchars($o['nama']); ?> (Stok: <?php echo $o['stok']; ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-2">
        <input id="qty" type="number" min="1" value="1" class="form-control">
      </div>
      <button id="addBtn" class="btn btn-primary w-100">Sosa Aimoruk</button>
    </div>
  </div>

  <div class="col-md-7">
    <div class="card p-3">
      <h6>Kompras</h6>
      <div id="cartArea">
        <p class="text-muted">Seidauk iha item.</p>
      </div>

      <div class="mt-3">
        <label>Simu ona</label>
        <input id="diterima" type="number" step="0.01" class="form-control mb-2">
        <div class="d-flex gap-2">
          <button id="checkoutBtn" class="btn btn-success">Checkout</button>
          <button id="clearBtn" class="btn btn-secondary">Hamoos</button>
        </div>
      </div>

      <form id="checkoutForm" method="post" style="display:none;">
        <input type="hidden" name="items" id="itemsInput">
        <input type="hidden" name="diterima" id="diterimaInput">
        <input type="hidden" name="checkout" value="1">
      </form>
    </div>
  </div>
</div>

<script>
const select = document.getElementById('selectObat');
const qtyInput = document.getElementById('qty');
const addBtn = document.getElementById('addBtn');
let cart = [];

function renderCart(){
  const area = document.getElementById('cartArea');
  if(cart.length === 0){ area.innerHTML = '<p class="text-muted">Seidauk iha item.</p>'; return; }
  let html = '<table class="table table-sm"><thead><tr><th>Naran</th><th>Folin</th><th>Qty</th><th>Subtotal</th><th></th></tr></thead><tbody>';
  let total = 0;
  cart.forEach((c, idx) => {
    const sub = c.harga * c.qty;
    total += sub;
    html += `<tr>
      <td>${c.nama}</td>
      <td>${Number(c.harga).toLocaleString()}</td>
      <td><input type="number" value="${c.qty}" min="1" onchange="updateQty(${idx}, this.value)" class="form-control form-control-sm"></td>
      <td>${sub.toLocaleString()}</td>
      <td><button class="btn btn-sm btn-danger" onclick="removeItem(${idx})">Hapus</button></td>
    </tr>`;
  });
  html += `</tbody></table><div class="text-end"><h5>Total: <strong id="totalShow">${total.toLocaleString()}</strong></h5></div>`;
  area.innerHTML = html;
}

function updateQty(i,v){ cart[i].qty = parseInt(v)||1; renderCart(); }

function removeItem(i){ cart.splice(i,1); renderCart(); }

addBtn.addEventListener('click', ()=>{
  const id = select.value;
  if(!id) return alert('Pilih obat terlebih dahulu');
  const nama = select.options[select.selectedIndex].dataset.nama;
  const harga = parseFloat(select.options[select.selectedIndex].dataset.harga);
  const stok = parseInt(select.options[select.selectedIndex].dataset.stok);
  const qty = parseInt(qtyInput.value) || 1;
  if(qty > stok) return alert('Jumlah melebihi stok');
  // jika ada, tambahkan qty
  const idx = cart.findIndex(c=>c.id==id);
  if(idx >= 0){ cart[idx].qty += qty; } else cart.push({id:parseInt(id),nama, harga, qty});
  renderCart();
});

document.getElementById('clearBtn').addEventListener('click', ()=>{ cart=[]; renderCart(); });

document.getElementById('checkoutBtn').addEventListener('click', ()=>{
  if(cart.length===0) return alert('Keranjang kosong');
  const diterima = parseFloat(document.getElementById('diterima').value);
  if(isNaN(diterima)) return alert('Masukkan jumlah diterima');
  // set form values
  document.getElementById('itemsInput').value = JSON.stringify(cart);
  document.getElementById('diterimaInput').value = diterima;
  document.getElementById('checkoutForm').submit();
});

renderCart();
</script>

<?php require 'footer.php'; ?>
