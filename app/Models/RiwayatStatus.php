// app/Models/DetailPesanan.php
class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;
    protected $fillable = ['id_pesanan', 'id_produk', 'jumlah', 'harga_satuan', 'subtotal'];

    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan'); }
    public function produk() { return $this->belongsTo(Produk::class, 'id_produk', 'id_produk'); }
}

// app/Models/Pembayaran.php
class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;
    protected $fillable = ['id_pesanan', 'metode', 'jumlah_bayar', 'status_bayar', 'tanggal_bayar'];

    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan'); }
}

// app/Models/RiwayatStatus.php
class RiwayatStatus extends Model
{
    protected $table = 'riwayat_status';
    protected $primaryKey = 'id_riwayat';
    public $timestamps = false;
    protected $fillable = ['id_pesanan', 'id_admin', 'status_lama', 'status_baru', 'waktu_ubah'];

    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan'); }
    public function admin() { return $this->belongsTo(Pengguna::class, 'id_admin', 'id_pengguna'); }
}

// app/Models/Notifikasi.php
class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notif';
    public $timestamps = false;
    protected $fillable = ['id_pengguna', 'id_pesanan', 'pesan', 'dibaca', 'created_at'];

    public function pengguna() { return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna'); }
    public function pesanan() { return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan'); }
}