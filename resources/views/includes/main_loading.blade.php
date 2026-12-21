<style type="text/css">
    .main-loading {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100%;
        z-index: 9999;
        background: rgba(255, 255, 255, 0.65);
        backdrop-filter: blur(2px);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .main-loading .enc_spinner {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 4px solid #E4E6E8;
        border-top-color: #47D6B6;
        animation: enc-spin .8s linear infinite;
    }

    @keyframes enc-spin {
        to {
            transform: rotate(360deg);
        }
    }
</style>

<div class="main-loading">
    <div class="enc_spinner" role="status" aria-label="Loading"></div>
</div>

<script>
    $(document).ready(function () {
        $(".main-loading").fadeOut('slow');
    });
</script>
