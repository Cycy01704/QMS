<x-admin-layout>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-1" style="color: var(--qms-navy);">Site Settings</h4>
    </div>

    <div class="row">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="site_name" class="form-label fw-bold">Site Name</label>
                            <input type="text" class="form-control" id="site_name" name="site_name" value="{{ old('site_name', $settings['site_name']) }}" required>
                            @error('site_name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="site_logo" class="form-label fw-bold">Site Logo</label>
                            @if($settings['site_logo'])
                                <div class="mb-2">
                                    <img src="{{ Storage::url($settings['site_logo']) }}" alt="Logo" class="img-thumbnail" style="max-height: 60px;">
                                </div>
                            @endif
                            <input type="file" class="form-control" id="site_logo" name="site_logo" accept="image/*">
                            <div class="form-text">Recommended: 200x50px.</div>
                        </div>

                        <hr class="my-4">
                        <h5 class="fw-bold mb-3" style="color: var(--qms-navy);">Display Configuration</h5>

                        <div class="mb-4">
                            <label for="display_video" class="form-label fw-bold">Advertisement Video</label>
                            @if($settings['display_video'])
                                <div class="mb-2">
                                    <video src="{{ Storage::url($settings['display_video']) }}" class="img-thumbnail" style="max-height: 100px;" muted></video>
                                    <div class="small text-muted">Currently using custom video</div>
                                </div>
                            @endif
                            <input type="file" class="form-control" id="display_video" name="display_video" accept="video/mp4,video/x-m4v,video/*">
                            <div class="form-text">MP4 format recommended. Max size: 50MB.</div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Announcement Tickers (Up to 5)</label>
                            @for($i = 1; $i <= 5; $i++)
                                <div class="input-group mb-2">
                                    <span class="input-group-text bg-light">#{{ $i }}</span>
                                    <input type="text" class="form-control" name="display_ticker_{{ $i }}" value="{{ old('display_ticker_'.$i, $settings['display_ticker_'.$i]) }}" placeholder="Enter announcement text...">
                                </div>
                            @endfor
                            <div class="form-text">These messages will scroll sequentially at the bottom of the display screen.</div>
                        </div>

                        <div class="mb-4">
                            <label for="kiosk_background" class="form-label fw-bold">Kiosk Welcome Background</label>
                            @if($settings['kiosk_background'])
                                <div class="mb-2">
                                    @php $ext = pathinfo($settings['kiosk_background'], PATHINFO_EXTENSION); @endphp
                                    @if(in_array(strtolower($ext), ['mp4', 'mov', 'ogg', 'qt']))
                                        <video src="{{ Storage::url($settings['kiosk_background']) }}" class="img-thumbnail" style="max-height: 100px;" muted></video>
                                    @else
                                        <img src="{{ Storage::url($settings['kiosk_background']) }}" class="img-thumbnail" style="max-height: 100px;">
                                    @endif
                                    <div class="small text-muted">Currently using custom kiosk background</div>
                                </div>
                            @endif
                            <input type="file" class="form-control" id="kiosk_background" name="kiosk_background" accept="video/*,image/*">
                            <div class="form-text">Upload a video (MP4) or a high-res photo for the kiosk welcome screen.</div>
                        </div>

                        <hr class="my-4">
                        <h5 class="fw-bold mb-3" style="color: var(--qms-navy);">Printer Configuration</h5>

                        <div class="mb-4">
                            <label for="printer_name" class="form-label fw-bold">Printer Name / Path</label>
                            <input type="text" class="form-control" id="printer_name" name="printer_name" value="{{ old('printer_name', $settings['printer_name'] ?? '') }}" placeholder="e.g. EPSON TM-T82II or \\localhost\XP-80">
                            <div class="form-text">Enter the exact name of the printer as it appears in Windows, or the shared network path.</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label for="ticket_width" class="form-label fw-bold">Ticket Width (mm)</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="ticket_width" name="ticket_width" value="{{ old('ticket_width', $settings['ticket_width']) }}" min="20" max="300">
                                    <span class="input-group-text">mm</span>
                                </div>
                                <div class="form-text">Standard thermal: 80mm or 58mm.</div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label for="ticket_height" class="form-label fw-bold">Ticket Height (mm)</label>
                                <div class="input-group">
                                    <input type="number" class="form-control" id="ticket_height" name="ticket_height" value="{{ old('ticket_height', $settings['ticket_height']) }}" min="20" max="500">
                                    <span class="input-group-text">mm</span>
                                </div>
                                <div class="form-text">Standard length: 100mm to 150mm.</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end pt-2">
                            <button type="submit" class="btn btn-navy px-4"><i class="bi bi-save me-1"></i> Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
