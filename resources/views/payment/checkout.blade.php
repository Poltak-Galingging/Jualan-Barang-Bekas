<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - dealmarket</title>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top left, #1e1b4b, #030617);
            color: #fff;
            min-height: 100vh;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
        }
        .gradient-text {
            background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .btn-pay {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        }
    </style>
</head>
<body class="flex items-center justify-center p-6">
    <div class="glass max-w-lg w-full p-8 md:p-12 text-center shadow-2xl">
        <h1 class="text-3xl font-bold mb-4 gradient-text">Konfirmasi Pembayaran</h1>
        <p class="text-slate-400 mb-8">Anda akan membeli <strong>{{ $produk->nama_produk }}</strong> seharga <strong>Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong></p>
        
        <div class="mb-10 p-6 bg-white/5 rounded-2xl border border-white/10 text-left">
            <div class="flex justify-between mb-2">
                <span class="text-slate-400">Barang</span>
                <span class="font-medium text-white">{{ $produk->nama_produk }}</span>
            </div>
            <div class="flex justify-between mb-2">
                <span class="text-slate-400">Harga</span>
                <span class="font-medium text-white">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
            </div>
            <div class="border-t border-white/10 my-4"></div>
            <div class="flex justify-between items-center">
                <span class="text-lg font-bold text-white">Total</span>
                <span class="text-2xl font-bold text-indigo-400">Rp {{ number_format($produk->harga, 0, ',', '.') }}</span>
            </div>
        </div>

        <button id="pay-button" class="w-full py-4 rounded-xl btn-pay font-bold text-white shadow-lg shadow-indigo-500/20 hover:brightness-110 transform hover:scale-[1.02] transition duration-300">
            Bayar Sekarang
        </button>
        
        <a href="{{ route('produks.index') }}" class="block mt-6 text-slate-500 hover:text-slate-300 transition text-sm">Batalkan Transaksi</a>
    </div>

    <script type="text/javascript">
        var payButton = document.getElementById('pay-button');
        payButton.onclick = function () {
            window.snap.pay('{{ $snapToken }}', {
                onSuccess: function(result) {
                    window.location.href = "{{ route('payment.success') }}?order_id=" + result.order_id + "&transaction_status=" + result.transaction_status;
                },
                onPending: function(result) {
                    alert("Selesaikan pembayaran Anda.");
                },
                onError: function(result) {
                    alert("Pembayaran gagal.");
                },
                onClose: function() {
                    alert('Anda menutup popup pembayaran.');
                }
            });
        };
    </script>
</body>
</html>
