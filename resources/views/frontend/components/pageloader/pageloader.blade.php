<style>
    @-webkit-keyframes spin {
        0% {
            -webkit-transform: rotate(0deg);
        }

        100% {
            -webkit-transform: rotate(360deg);
        }
    }

    @keyframes spin {
        0% {
            transform: rotate(0deg);
        }

        100% {
            transform: rotate(360deg);
        }
    }
</style>

<div id="page-loader"
    style="position: fixed; width: 100%; height: 100vh; background: white; z-index: 9999; display: flex; justify-content: center; align-items: center;">
    <div
        style="border: 6px solid #f3f3f3; border-radius: 50%; border-top: 4px solid #FF5520; width: 100px; height: 100px; -webkit-animation: spin 2s linear infinite; animation: spin 2s linear infinite;">
    </div>
</div>

<script>
    window.onload = function() {
        var loaderDuration = 2000;

        setTimeout(function() {
            document.getElementById('page-loader').style.display = 'none';
        }, loaderDuration);
    };
</script>
