<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Services\RajaOngkirService;

use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;

class TransaksiController extends BaseController
{
    protected $cart;
    protected $transactionModel;
    protected $transactionDetailModel;

    // LOAD HELPER DI CONSTRUCTOR SESUAI INSTRUKSI DOSEN
    public function __construct()
    {
        // 'promo' otomatis memanggil file 'promo_helper.php' yang berisi aturan bisnis terbaru
        helper(['number', 'form', 'promo']);
        
        $this->cart = service('cart');
        $this->transactionModel = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel(); 
    }

    public function index()
    {  
        $data = [
            'items' => $this->cart->contents(),
            'total' => $this->cart->total()
        ];

        return view('v_keranjang', $data);
    }

    public function cart_add()
    {
        $this->cart->insert([
            'id'      => $this->request->getPost('id'),
            'qty'     => 1,
            'price'   => $this->request->getPost('harga'),
            'name'    => $this->request->getPost('nama'),
            'options' => [
                'foto' => $this->request->getPost('foto')
            ]
        ]);
        
        session()->setFlashdata(
            'success',
            'Produk berhasil ditambahkan ke keranjang. 
            <a href="' . base_url('keranjang') . '">Lihat</a>'
        );
        
        return redirect()->to(base_url('/'));
    } 

    public function cart_edit()
    {
        $i = 1;
        foreach ($this->cart->contents() as $item) {
            $qty = $this->request->getPost('qty' . $i++);

            $this->cart->update([
                'rowid' => $item['rowid'],
                'qty'   => $qty
            ]);
        }

        session()->setFlashdata(
            'success',
            'Keranjang berhasil diperbarui'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_delete($rowid)
    {
        $this->cart->remove($rowid);

        session()->setFlashdata(
            'success',
            'Produk berhasil dihapus dari keranjang'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_clear()
    {
        $this->cart->destroy();

        session()->setFlashdata(
            'success',
            'Keranjang berhasil dikosongkan'
        );

        return redirect()->to(base_url('keranjang'));
    }

    public function checkout()
{  
    $total_belanja = $this->cart->total(); 
    
    // Tangkap data dari URL (Query String)
    $input_voucher = trim((string) $this->request->getVar('kode_voucher'));
    $alamat        = $this->request->getVar('alamat') ?? '';
    $kelurahan     = $this->request->getVar('kelurahan') ?? '';

    $voucher_code = (!empty($input_voucher)) ? $input_voucher : ''; 
    $ongkir = 11000; 

    // Panggil helper promo
    $biaya_jasa     = hitung_biaya_jasa($total_belanja);
    $diskon_voucher = hitung_diskon_voucher($total_belanja, $voucher_code);
    $free_mouse     = hitung_free_mouse($total_belanja);

    $subtotal_akhir = ($total_belanja - $diskon_voucher) + $biaya_jasa - $free_mouse;
    $grand_total    = $subtotal_akhir + $ongkir;

    $data = [
        'items'          => $this->cart->contents(),
        'total'          => $total_belanja,
        'voucher_code'   => $voucher_code,
        'biaya_jasa'     => $biaya_jasa,
        'diskon_voucher' => $diskon_voucher,
        'free_mouse'     => $free_mouse,
        'subtotal_akhir' => $subtotal_akhir,
        'ongkir'         => $ongkir,
        'grand_total'    => $grand_total,
        
        // Kirim data alamat dan kelurahan balik ke view
        'alamat'         => $alamat,
        'kelurahan_id'   => $kelurahan 
    ];

    return view('v_checkout', $data);
}
    public function destinations()
    {
        $search = $this->request->getGet('q'); 

        $service = new RajaOngkirService();
        $response = $service->getDestination($search);

        $results = [];
        $data = $response['data'] ?? [];

        foreach ($data as $item) {
            $results[] = [
                'id'   => $item['id'],
                'text' => $item['label']
            ];
        }

        return $this->response->setJSON([
            'results' => $results
        ]);
    }

    public function costs()
    {
        $origin = '64999';
        $destination = $this->request->getGet('destination');
        $weight = '1000';
        $courier = 'jne'; 

        $service = new RajaOngkirService();
        $response = $service->getCost($origin, $destination, $weight, $courier);

        $results = [];
        $data = $response['data'] ?? [];

        foreach ($data as $item) {
            $results[] = [
                'service'     => $item['service'],
                'description' => $item['description'],
                'cost'        => $item['cost'],
                'etd'         => $item['etd']
            ];
        }
        return $this->response->setJSON($results);
    }

    public function buy()
    { 
        $cartItems = $this->cart->contents();

        if (empty($cartItems)) {
            return redirect()->back()->with('error', 'Keranjang belanja Anda kosong.');
        }

        $db = \Config\Database::connect();
        $db->transStart(); 

        // 1. Ambil total belanja langsung dari library Cart agar 100% akurat
        $total_belanja = $this->cart->total();

        // 2. Gunakan getVar untuk menangkap data voucher dan pastikan di-trim
        $input_voucher = trim((string) $this->request->getVar('kode_voucher'));
        $voucher_code  = (!empty($input_voucher)) ? $input_voucher : '';
        
        // 3. Tangkap data ongkir dari form
        $ongkir        = (int) $this->request->getVar('ongkir');

        // 4. Hitung ulang komponen menggunakan helper promo secara resmi di sisi server
        $biaya_jasa     = hitung_biaya_jasa($total_belanja);
        $diskon_voucher = hitung_diskon_voucher($total_belanja, $voucher_code);
        $free_mouse     = hitung_free_mouse($total_belanja);
        
        // 5. Rumus kalkulasi hasil akhir
        $subtotal_akhir = ($total_belanja - $diskon_voucher) + $biaya_jasa - $free_mouse;
        $total_akhir    = $subtotal_akhir + $ongkir;

        // 6. Menyusun data array untuk disimpan ke tabel transaction
        $transaction = [
            'username'       => $this->request->getVar('username'),
            'alamat'         => $this->request->getVar('alamat'),
            'ongkir'         => $ongkir,
            'biaya_jasa'     => $biaya_jasa,      
            'voucher_code'   => (!empty($voucher_code)) ? $voucher_code : null, // Simpan NULL jika memang tidak pakai voucher
            'diskon_voucher' => $diskon_voucher,  
            'free_mouse'     => $free_mouse,      
            'subtotal_akhir' => $subtotal_akhir,  
            'total_harga'    => $total_akhir,    
            'status'         => 0, 
        ];

        // Memasukkan data ke tabel transaction
        if (!$this->transactionModel->insert($transaction)) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Gagal membuat transaksi');
        }

        $transactionId = $this->transactionModel->getInsertID();

        // Memasukkan item ke tabel detail transaksi
        foreach ($cartItems as $item) {
            $this->transactionDetailModel->insert([
                'transaction_id' => $transactionId,
                'product_id'     => $item['id'],
                'jumlah'         => $item['qty'],
                'diskon'         => 0,
                'subtotal_harga' => $item['qty'] * $item['price'] 
            ]);
        }

        $db->transComplete();

        if (!$db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal memproses transaksi database');
        }

        // Mengosongkan keranjang belanja setelah sukses
        $this->cart->destroy();
        return redirect()->to(base_url())->with('success', 'Transaksi berhasil diproses!');
    }

    public function history()
    {
        $username = session()->get('username'); 
     
        $transactions = $this->transactionModel->where('username', $username)->findAll();
        $transactionIds = array_column($transactions, 'id');

        $products = [];
        if (!empty($transactionIds)) {
            $products = $this->transactionDetailModel->getProductsByTransactionIds($transactionIds);
        }

        $data = [
            'username'      => $username,
            'transactions'  => $transactions,
            'products'      => $products
        ]; 

        return view('v_history', $data);
    }
}