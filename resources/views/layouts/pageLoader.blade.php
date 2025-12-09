<style>
  #pageLoaderBar {
    position: fixed;
    top: 80px;
    left: 0;
    width: 0%;
    height: 5px;
    background: linear-gradient(270deg, #9055fd, #c4a5fe, #7a52f9);
    background-size: 600% 600%;
    border-radius: 3px;
    box-shadow: 0 0 12px rgba(144, 85, 253, 0.9);
    z-index: 9999;
    transition: width 0.3s ease-out, opacity 0.5s ease;
    animation: pulseGradient 3s ease infinite;
    opacity: 0;
  }

  @keyframes pulseGradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
  }
</style>

<div id="pageLoaderBar"></div>

<script>
  let progress = 0;
  let progressInterval;

  function startLoader() {
    const loader = document.getElementById('pageLoaderBar');
    loader.style.opacity = '1';
    progress = 0;
    loader.style.width = '0%';

    progressInterval = setInterval(() => {
      if (progress < 85) {
        progress += Math.random() * 3;
        if(progress > 85) progress = 85;
        loader.style.width = progress + '%';
      } else {
        clearInterval(progressInterval);
      }
    }, 200);
  }

  function finishLoader() {
    const loader = document.getElementById('pageLoaderBar');
    clearInterval(progressInterval);
    loader.style.width = '100%';

    setTimeout(() => {
      loader.style.opacity = '0';
      setTimeout(() => {
        loader.style.width = '0%';
      }, 500);
    }, 400);
  }

</script>