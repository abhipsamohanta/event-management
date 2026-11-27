@extends('layouts.admin')

@section('title', 'Live QR Ticket Scanner & Gate Check-in — Admin')
@section('page-title', 'Live QR Ticket Scanner')

@push('styles')
<style>
    #reader video {
        border-radius: 1.5rem !important;
        object-fit: cover !important;
        width: 100% !important;
    }
    #reader {
        border: none !important;
    }
</style>
@endpush

@section('content')
<div class="space-y-6 max-w-5xl" x-data="qrScanner()">

    <!-- Header Banner -->
    <div class="bg-gradient-to-r from-indigo-600 via-purple-600 to-[#6342e8] rounded-3xl p-6 text-white shadow-xl shadow-indigo-500/15 flex flex-col sm:flex-row items-center justify-between gap-4">
        <div>
            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-white/20 mb-2">
                Gate Entry Control
            </span>
            <h2 class="text-2xl font-black font-display">Real-Time QR Admission Scanner</h2>
            <p class="text-xs text-indigo-100 mt-1 max-w-xl">
                Point your mobile or desktop webcam at the attendee's digital QR pass. Valid passes are marked as attended instantly with audio feedback.
            </p>
        </div>
        <div class="flex items-center space-x-2 shrink-0">
            <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-bold bg-white text-[#6342e8] shadow-xs">
                <span class="w-2 h-2 rounded-full bg-emerald-500 mr-2 animate-ping"></span>
                Gate Scanner Ready
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        
        <!-- Camera Viewfinder & Manual Input (7 Cols) -->
        <div class="lg:col-span-7 space-y-6">
            
            <!-- Scanner Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm relative overflow-hidden">
                <div class="flex items-center justify-between pb-4 mb-4 border-b border-slate-100">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-8 h-8 rounded-xl bg-purple-50 text-[#6342e8] flex items-center justify-center text-sm font-bold">
                            <i class="fa-solid fa-camera"></i>
                        </div>
                        <span class="text-sm font-bold text-slate-900">Live Camera Stream</span>
                    </div>

                    <div class="flex items-center space-x-2">
                        <button type="button" @click="toggleScanner()" 
                                class="px-3.5 py-1.5 rounded-full text-xs font-bold transition flex items-center space-x-1.5"
                                :class="isScanning ? 'bg-rose-50 text-rose-600 hover:bg-rose-100' : 'bg-brand-50 text-[#6342e8] hover:bg-brand-100'">
                            <i class="fa-solid" :class="isScanning ? 'fa-video-slash' : 'fa-video'"></i>
                            <span x-text="isScanning ? 'Stop Camera' : 'Start Camera'"></span>
                        </button>
                    </div>
                </div>

                <!-- Camera Element Box -->
                <div class="bg-slate-950 rounded-2xl overflow-hidden aspect-[4/3] flex items-center justify-center relative shadow-inner">
                    <div id="reader" class="w-full h-full"></div>

                    <!-- Placeholder when camera is stopped -->
                    <div x-show="!isScanning" class="absolute inset-0 flex flex-col items-center justify-center text-center p-6 bg-slate-900 text-white z-10">
                        <div class="w-16 h-16 rounded-full bg-white/10 flex items-center justify-center text-2xl text-purple-300 mb-3 animate-pulse">
                            <i class="fa-solid fa-qrcode"></i>
                        </div>
                        <p class="text-sm font-bold">Camera is currently paused</p>
                        <p class="text-xs text-slate-400 mt-1 max-w-xs">Click below to activate your browser webcam and start scanning passes.</p>
                        <button type="button" @click="toggleScanner()" class="mt-4 px-6 py-2.5 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-full text-xs font-bold shadow-md transition">
                            Activate Camera
                        </button>
                    </div>
                </div>

                <!-- Manual Reference Code Input Form -->
                <div class="mt-6 pt-5 border-t border-slate-100">
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Manual Reference Code Lookup
                    </label>
                    <form @submit.prevent="verifyCode(manualCode)" class="flex items-center space-x-2">
                        <div class="relative flex-1">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 text-xs font-mono">
                                <i class="fa-solid fa-ticket"></i>
                            </span>
                            <input type="text" x-model="manualCode" placeholder="e.g. EVT-2026-X89K" 
                                   class="w-full pl-9 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-2xl text-xs font-mono font-bold text-slate-900 focus:bg-white focus:border-[#6342e8] uppercase focus:outline-none">
                        </div>
                        <button type="submit" 
                                :disabled="!manualCode || verifying"
                                class="px-5 py-2.5 bg-[#6342e8] hover:bg-[#5534dc] text-white rounded-2xl text-xs font-bold shadow-xs transition disabled:opacity-40">
                            <span x-show="!verifying">Verify Pass</span>
                            <span x-show="verifying"><i class="fa-solid fa-spinner fa-spin"></i></span>
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Verification Results & Recent Stream (5 Cols) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Result Card -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm min-h-[260px] flex flex-col justify-center">
                
                <!-- Waiting State -->
                <div x-show="!lastResult" class="text-center py-8">
                    <div class="w-14 h-14 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center text-xl mx-auto mb-3">
                        <i class="fa-solid fa-barcode"></i>
                    </div>
                    <h4 class="text-sm font-bold text-slate-700">Awaiting Scan</h4>
                    <p class="text-xs text-slate-400 mt-1 max-w-xs mx-auto">
                        Hold ticket QR code steady inside the viewfinder or type the reference code.
                    </p>
                </div>

                <!-- Verified Success State -->
                <div x-show="lastResult && lastResult.success" x-cloak 
                     class="p-6 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-center space-y-3 animate-zoom-in">
                    <div class="w-14 h-14 rounded-full bg-emerald-500 text-white flex items-center justify-center text-2xl mx-auto shadow-md shadow-emerald-500/25">
                        <i class="fa-solid fa-check"></i>
                    </div>
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-emerald-100 text-emerald-800">
                            Admission Granted
                        </span>
                        <h3 class="text-xl font-black text-emerald-950 font-display mt-2" x-text="lastResult.attendee"></h3>
                        <p class="text-xs font-bold text-emerald-800 font-mono mt-0.5" x-text="lastResult.reference"></p>
                    </div>

                    <div class="bg-white/80 p-3 rounded-xl border border-emerald-200 text-xs text-slate-700 space-y-1 text-left">
                        <div class="flex justify-between">
                            <span class="text-slate-500 font-medium">Event:</span>
                            <span class="font-bold text-slate-900 truncate max-w-[180px]" x-text="lastResult.event"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500 font-medium">Quantity:</span>
                            <span class="font-bold text-slate-900" x-text="lastResult.tickets + ' Ticket(s)'"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500 font-medium">Tier:</span>
                            <span class="font-bold text-[#6342e8]" x-text="lastResult.tier"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-500 font-medium">Check-in Time:</span>
                            <span class="font-bold text-emerald-700" x-text="lastResult.checked_in_at"></span>
                        </div>
                    </div>
                </div>

                <!-- Error / Already Checked In State -->
                <div x-show="lastResult && !lastResult.success" x-cloak 
                     class="p-6 rounded-2xl bg-rose-50 border-2 border-rose-300 text-center space-y-3 animate-zoom-in">
                    <div class="w-14 h-14 rounded-full bg-rose-500 text-white flex items-center justify-center text-2xl mx-auto shadow-md shadow-rose-500/25">
                        <i class="fa-solid fa-xmark"></i>
                    </div>
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest bg-rose-100 text-rose-800" 
                              x-text="lastResult.status === 'already_attended' ? 'Already Checked In' : 'Entry Denied'"></span>
                        <h3 class="text-lg font-black text-rose-950 font-display mt-2" x-text="lastResult.message"></h3>
                        <p class="text-xs font-bold text-rose-800 font-mono mt-0.5" x-text="lastResult.reference"></p>
                    </div>
                    <div x-show="lastResult.attendee" class="text-xs text-rose-700">
                        Holder: <strong x-text="lastResult.attendee"></strong>
                    </div>
                </div>

            </div>

            <!-- Recent Check-ins Feed -->
            <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-4">
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Recent Gate Check-ins</h4>
                    <span class="text-[10px] font-bold text-[#6342e8] bg-brand-50 px-2.5 py-0.5 rounded-full" x-text="history.length + ' Scanned'"></span>
                </div>

                <div class="space-y-2.5 max-h-60 overflow-y-auto">
                    <template x-for="item in history" :key="item.time + item.reference">
                        <div class="p-2.5 rounded-xl border flex items-center justify-between text-xs transition"
                             :class="item.success ? 'bg-emerald-50/50 border-emerald-100' : 'bg-rose-50/50 border-rose-100'">
                            <div class="min-w-0 pr-2">
                                <p class="font-bold text-slate-900 truncate" x-text="item.attendee || item.reference"></p>
                                <p class="text-[10px] text-slate-400 font-mono" x-text="item.reference"></p>
                            </div>
                            <div class="text-right shrink-0">
                                <span class="inline-block font-bold text-[10px] px-2 py-0.5 rounded-full"
                                      :class="item.success ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800'"
                                      x-text="item.success ? 'Admitted' : 'Rejected'"></span>
                                <p class="text-[9px] text-slate-400 mt-0.5" x-text="item.time"></p>
                            </div>
                        </div>
                    </template>

                    <div x-show="history.length === 0" class="text-center py-6 text-xs text-slate-400 italic">
                        No passes checked in this session yet.
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection

@push('scripts')
<!-- HTML5-QRCode Scanner Library CDN -->
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
function qrScanner() {
    return {
        html5QrCode: null,
        isScanning: false,
        verifying: false,
        manualCode: '',
        lastResult: null,
        history: [],

        init() {
            // Web Audio sound synthesizer for instant admission chime
            this.audioCtx = null;
        },

        playChime(success) {
            try {
                if (!this.audioCtx) {
                    this.audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                }
                const osc = this.audioCtx.createOscillator();
                const gain = this.audioCtx.createGain();
                osc.connect(gain);
                gain.connect(this.audioCtx.destination);

                if (success) {
                    // Success chime (880Hz then 1760Hz)
                    osc.frequency.setValueAtTime(880, this.audioCtx.currentTime);
                    osc.frequency.setValueAtTime(1320, this.audioCtx.currentTime + 0.1);
                    gain.gain.setValueAtTime(0.3, this.audioCtx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, this.audioCtx.currentTime + 0.35);
                    osc.start();
                    osc.stop(this.audioCtx.currentTime + 0.35);
                } else {
                    // Buzz for invalid / already checked in (220Hz low tone)
                    osc.frequency.setValueAtTime(220, this.audioCtx.currentTime);
                    gain.gain.setValueAtTime(0.3, this.audioCtx.currentTime);
                    gain.gain.exponentialRampToValueAtTime(0.01, this.audioCtx.currentTime + 0.3);
                    osc.start();
                    osc.stop(this.audioCtx.currentTime + 0.3);
                }
            } catch (e) {
                console.log('Audio feedback not permitted without interaction');
            }
        },

        toggleScanner() {
            if (this.isScanning) {
                this.stopScanner();
            } else {
                this.startScanner();
            }
        },

        startScanner() {
            this.html5QrCode = new Html5Qrcode("reader");
            const config = { fps: 10, qrbox: { width: 250, height: 250 } };

            this.html5QrCode.start(
                { facingMode: "environment" },
                config,
                (decodedText) => {
                    if (!this.verifying) {
                        this.verifyCode(decodedText);
                    }
                },
                (error) => {
                    // Frame scan failed, normal during camera search
                }
            ).then(() => {
                this.isScanning = true;
            }).catch(err => {
                alert('Camera permission denied or camera unavailable: ' + err);
            });
        },

        stopScanner() {
            if (this.html5QrCode) {
                this.html5QrCode.stop().then(() => {
                    this.isScanning = false;
                }).catch(err => {
                    this.isScanning = false;
                });
            }
        },

        verifyCode(code) {
            if (!code || this.verifying) return;
            this.verifying = true;

            fetch("{{ route('admin.bookings.verify-qr') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    "Accept": "application/json"
                },
                body: JSON.stringify({ code: code })
            })
            .then(res => res.json())
            .then(data => {
                this.lastResult = data;
                this.playChime(data.success);

                // Add to history stream
                this.history.unshift({
                    success: data.success,
                    attendee: data.attendee || 'Unknown',
                    reference: data.reference || code,
                    time: new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
                });

                this.manualCode = '';
                this.verifying = false;
            })
            .catch(err => {
                this.lastResult = {
                    success: false,
                    status: 'error',
                    message: 'Network verification error. Please retry.'
                };
                this.playChime(false);
                this.verifying = false;
            });
        }
    }
}
</script>
@endpush
