@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white rounded-xl shadow-lg">
    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 border border-indigo-100 p-4 rounded-xl mb-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-800">Mode Absensi Otomatis</h2>
                <p class="text-xs text-slate-500">Scan pertama = Jam Masuk, scan kedua = Jam Pulang</p>
            </div>
            <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-lg shadow-sm border border-slate-200 text-xs font-semibold text-indigo-600">
                Auto Mode
            </div>
        </div>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div class="flex space-x-4">
            <button id="qr-mode" class="flex items-center space-x-2 px-6 py-3 rounded-lg transition-colors bg-blue-600 text-white">
                QR Scanner
            </button>
            <button id="rfid-mode" class="flex items-center space-x-2 px-6 py-3 rounded-lg transition-colors bg-slate-100 text-slate-600 hover:bg-slate-200">
                RFID Reader
            </button>
        </div>
        <div class="flex items-center gap-2 px-4 py-2 rounded-lg border text-sm font-medium {{ $config?->is_active ? 'bg-green-50 text-green-700 border-green-200' : 'bg-slate-50 text-slate-500 border-slate-200' }}">
            <span>{{ $config?->is_active ? 'WA Auto-Send ON' : 'WA Auto-Send OFF' }}</span>
        </div>
    </div>

    <div class="relative min-h-[300px] bg-slate-50 border-2 border-dashed border-slate-300 rounded-lg flex flex-col items-center justify-center p-4">
        <div id="reader" class="w-full h-full"></div>

        <form id="rfid-form" class="hidden w-full max-w-md text-center">
            <div class="mb-4">
                <h3 class="text-xl font-semibold text-slate-700">Ready to Scan Card</h3>
                <p class="text-sm text-slate-500">Tap your RFID card on the reader</p>
            </div>
            <input
                id="rfid-input"
                type="text"
                class="w-full p-2 border border-slate-300 rounded focus:ring-2 focus:ring-indigo-500 outline-none opacity-50"
                placeholder="RFID Input..."
                autocomplete="off"
            />
        </form>

        <div id="scan-result" class="hidden absolute inset-0 flex flex-col items-center justify-center bg-white bg-opacity-95 z-10 transition-all p-4 text-center">
            <p id="scan-message" class="text-xl font-bold"></p>
            <p id="scan-name" class="text-2xl font-bold text-slate-800 mt-2"></p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    const resultPanel = document.getElementById('scan-result');
    const resultMessage = document.getElementById('scan-message');
    const resultName = document.getElementById('scan-name');
    const rfidForm = document.getElementById('rfid-form');
    const rfidInput = document.getElementById('rfid-input');
    const reader = document.getElementById('reader');
    let scanMode = 'QR';
    let scanType = null;
    let qrScanner;

    const setResult = (success, message, name) => {
        resultPanel.classList.remove('hidden');
        resultMessage.textContent = message;
        resultMessage.className = success ? 'text-xl font-bold text-green-700' : 'text-xl font-bold text-red-700';
        resultName.textContent = name || '';
        setTimeout(() => {
            resultPanel.classList.add('hidden');
            resultMessage.textContent = '';
            resultName.textContent = '';
        }, 4000);
    };

    const sendScan = async (code, method) => {
        const response = await fetch('{{ route('scan.record') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                code,
                method,
                scan_type: scanType,
            }),
        });

        if (response.ok) {
            const data = await response.json();
            setResult(true, 'Berhasil Absen ' + (data.scan_type || 'MASUK'), data.member?.name || '');
        } else {
            const data = await response.json();
            setResult(false, data.message || 'Data tidak ditemukan');
        }
    };

    const startQrScanner = () => {
        if (!window.Html5QrcodeScanner) return;
        if (qrScanner) {
            qrScanner.clear();
        }
        qrScanner = new Html5QrcodeScanner('reader', { fps: 10, qrbox: { width: 250, height: 250 } }, false);
        qrScanner.render((decodedText) => {
            sendScan(decodedText, 'QR');
        });
    };

    startQrScanner();

    document.getElementById('qr-mode').addEventListener('click', () => {
        scanMode = 'QR';
        rfidForm.classList.add('hidden');
        reader.classList.remove('hidden');
        startQrScanner();
    });

    document.getElementById('rfid-mode').addEventListener('click', () => {
        scanMode = 'RFID';
        rfidForm.classList.remove('hidden');
        reader.classList.add('hidden');
        if (qrScanner) {
            qrScanner.clear();
        }
        rfidInput.focus();
    });

    rfidForm.addEventListener('submit', (event) => {
        event.preventDefault();
        if (!rfidInput.value.trim()) return;
        sendScan(rfidInput.value.trim(), 'RFID');
        rfidInput.value = '';
    });

    rfidInput.addEventListener('change', () => {
        if (rfidInput.value.trim()) {
            sendScan(rfidInput.value.trim(), 'RFID');
            rfidInput.value = '';
        }
    });
</script>
@endpush
