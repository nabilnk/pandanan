<!-- resources/views/users/orders/create.blade.php -->
@extends('layout.layout')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="text-center mb-4">Formulir Order Paket</h2>
            
            <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 shadow-lg rounded">
                @csrf
                
                {{-- Detail Paket (Asumsi dikirim dari Controller) --}}
                @if (isset($reservasiItem))
                <div class="alert alert-info text-center">
                    Anda memesan paket: <strong>{{ $reservasiItem->name }}</strong> dengan harga <strong>Rp{{ number_format($reservasiItem->price, 0, ',', '.') }}</strong>
                </div>
                <input type="hidden" name="reservasiitem_id" value="{{ $reservasiItem->id }}">
                <input type="hidden" id="rawPrice" value="{{ $reservasiItem->price }}">
                @endif

                <!-- Bagian Informasi Kontak -->
                <h4 class="mb-3 border-bottom pb-2">Informasi Kontak Pemesan</h4>
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label for="whatsapp" class="form-label">Nomor WhatsApp</label>
                    <input type="text" class="form-control" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required>
                </div>

                <!-- Bagian Tanggal -->
                <h4 class="mt-5 mb-3 border-bottom pb-2">Jadwal Reservasi</h4>
                <div class="mb-3">
                    <label for="start_date" class="form-label">Tanggal Mulai Program</label>
                    <input type="date" class="form-control" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                </div>
                <div class="mb-3">
                    <label for="end_date" class="form-label">Tanggal Selesai Program</label>
                    <input type="date" class="form-control" id="end_date" name="end_date" value="{{ old('end_date') }}" required>
                </div>

                <!-- TAMPILAN DURASI & TOTAL HARGA DINAMIS -->
                <div class="alert alert-success mt-4">
                    Durasi: <strong id="durationDays">0 Hari</strong><br>
                    Total Harga: <strong id="totalPrice">Rp0</strong>
                </div>

                <!-- Bagian Pembayaran QRIS dan Upload -->
                <h4 class="mt-5 mb-3 border-bottom pb-2">Pembayaran & Bukti Transfer</h4>

                <div class="mb-4 p-4 border rounded bg-light text-center">
                    <label class="form-label fw-bold lead">Scan QRIS untuk Pembayaran</label>
                    
                    <div class="my-3">
                        <img src="{{ asset('images/qris/qris_pembayaran.jpg') }}" alt="QRIS Pembayaran" style="max-width: 300px; border: 1px solid #ccc;">
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="payment_account" class="form-label">Nama Bank/E-Wallet Pengirim</label>
                    <input type="text" class="form-control" id="payment_account" name="payment_account" value="{{ old('payment_account') }}" placeholder="Contoh: BCA / Pandanan ">
                </div>

                <div class="mb-3">
                    <label for="proof_of_payment" class="form-label fw-bold">Upload Bukti Transfer <span class="text-danger">*</span></label>
                    <input type="file" class="form-control" id="proof_of_payment" name="proof_of_payment" required>
                    <div class="form-text">File JPG, PNG, atau PDF. Maksimal 5MB.</div>
                    @error('proof_of_payment') <div class="text-danger">{{ $message }}</div> @enderror
                </div>
                
                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg">Selesaikan Order & Upload Bukti</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection



@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        const rawPriceElement = document.getElementById('rawPrice');
        const durationDaysElement = document.getElementById('durationDays');
        const totalPriceElement = document.getElementById('totalPrice');
        
        if (!startDateInput || !endDateInput || !rawPriceElement) {
            console.error("Elemen tanggal atau harga tidak ditemukan.");
            return;
        }

        const pricePerDay = parseInt(rawPriceElement.value);
        
        const formatRupiah = (number) => {
            return 'Rp' + number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        };
        

        const parseDate = (dateString) => {
            if (!dateString) return null;
            
            if (dateString.includes('-')) {
                return new Date(dateString); 
            }

            const parts = dateString.split('/');
            if (parts.length === 3) {
                return new Date(`${parts[1]}/${parts[0]}/${parts[2]}`);
            }
            
            return new Date(dateString); 
        };

        // Fungsi Kalkulasi Utama
        const calculatePrice = () => {
            const startDateValue = startDateInput.value;
            const endDateValue = endDateInput.value;
            
            if (startDateValue && endDateValue) {
                const start = parseDate(startDateValue);
                const end = parseDate(endDateValue);

                // Cek apakah tanggal valid
                if (isNaN(start.getTime()) || isNaN(end.getTime())) {
                    console.error("Format tanggal tidak valid. Kalkulasi dihentikan.");
                    return;
                }

                // Jika tanggal akhir lebih kecil dari tanggal mulai
                if (end.getTime() < start.getTime()) {
                     durationDaysElement.textContent = '0 Hari (Tanggal Akhir Salah)';
                     totalPriceElement.textContent = formatRupiah(0);
                     return;
                }

                // 1. Hitung selisih dalam milidetik (memastikan kedua tanggal di awal hari)
                const startOfStartDay = new Date(start.getFullYear(), start.getMonth(), start.getDate());
                const startOfEndDay = new Date(end.getFullYear(), end.getMonth(), end.getDate());
                
                const timeDiff = Math.abs(startOfEndDay.getTime() - startOfStartDay.getTime());
                
                // 2. Konversi ke hari (1000ms * 3600s * 24h)
                let diffDays = Math.round(timeDiff / (1000 * 3600 * 24));
                
                // 3. Durasi Inklusif (Wajib: +1 hari)
                diffDays += 1; 

                // Minimal 1 hari
                if (diffDays <= 0) diffDays = 1; 

                const total = diffDays * pricePerDay;

                // Update Tampilan
                durationDaysElement.textContent = `${diffDays} Hari`;
                totalPriceElement.textContent = formatRupiah(total);
            } else {
                durationDaysElement.textContent = '0 Hari';
                totalPriceElement.textContent = formatRupiah(0);
            }
        };

        startDateInput.addEventListener('change', calculatePrice);
        endDateInput.addEventListener('change', calculatePrice);

        calculatePrice();
    });
</script>
@endpush