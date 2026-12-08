<!-- Custom Confirmation Modal Global (Menggantikan dialog confirm() bawaan browser) -->
<div class="custom-confirm-overlay" id="customConfirmOverlay" role="dialog" aria-modal="true" aria-labelledby="customConfirmTitle" aria-hidden="true">
    <div class="custom-confirm-card">
        <div class="custom-confirm-icon">
            <i class="bi bi-exclamation-triangle-fill"></i>
        </div>
        <h5 class="custom-confirm-title" id="customConfirmTitle">Konfirmasi Tindakan</h5>
        <p class="custom-confirm-message" id="customConfirmMessage">
            Apakah Anda yakin ingin melanjutkan tindakan ini?
        </p>
        <div class="custom-confirm-actions">
            <button type="button" class="btn btn-light border fw-semibold custom-confirm-cancel" id="customConfirmCancelBtn">
                Tidak, Batal
            </button>
            <button type="button" class="btn btn-danger fw-semibold custom-confirm-proceed" id="customConfirmProceedBtn">
                Ya, Lanjutkan
            </button>
        </div>
    </div>
</div>
