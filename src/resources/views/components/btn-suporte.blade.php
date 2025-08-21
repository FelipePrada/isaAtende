<style>
  #btn-suporte-whatsapp {
    position: fixed;
    bottom: 20px;
    right: 20px;
    background-color: #25D366;
    color: white;
    border-radius: 50%;
    width: 60px;
    height: 60px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-family: Arial, sans-serif;
    cursor: pointer;
    overflow: hidden;
    text-decoration: none;
    transition: border-radius 0.3s ease;
    z-index: 999;
  }

  #btn-suporte-whatsapp.show-text {
    border-radius: 12px;
  }

  #btn-suporte-whatsapp svg,
  #btn-suporte-whatsapp span {
    position: absolute;
    transition: opacity 0.4s ease;
  }

  #btn-suporte-whatsapp svg {
    width: 30px;
    height: 30px;
    fill: white;
    opacity: 1;
  }

  #btn-suporte-whatsapp span {
    font-size: 12px;
    opacity: 0;
    white-space: nowrap;
  }

  #btn-suporte-whatsapp.show-text svg {
    opacity: 0;
  }

  #btn-suporte-whatsapp.show-text span {
    opacity: 1;
  }
</style>

<a href="https://wa.me/5547988579151" target="_blank" id="btn-suporte-whatsapp" aria-label="Suporte via WhatsApp" title="Suporte via WhatsApp">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
    <path d="M20.52 3.48A11.87 11.87 0 0012 0C5.37 0 .02 5.35.02 12c0 2.1.55 4.16 1.6 6.01L0 24l6.32-1.65a11.89 11.89 0 005.68 1.48h.01c6.63 0 12-5.37 12-12 0-3.2-1.25-6.2-3.48-8.35zM12 21.7a9.67 9.67 0 01-4.9-1.37l-.35-.21-3.75.98.99-3.66-.23-.37a9.56 9.56 0 01-1.47-5 9.7 9.7 0 1116.3 6.9 9.68 9.68 0 01-6.59 2.73zm5.49-7.27c-.3-.15-1.77-.87-2.04-.96-.27-.1-.47-.15-.67.15s-.77.96-.94 1.16c-.17.2-.34.22-.63.07a8.22 8.22 0 01-2.42-1.5 9 9 0 01-1.67-2.07c-.17-.3 0-.46.13-.61.13-.13.3-.34.45-.51a1.91 1.91 0 00.28-.48.53.53 0 000-.54c-.07-.15-.67-1.62-.92-2.23s-.48-.5-.67-.51h-.57a1.2 1.2 0 00-.87.41c-.3.3-1.15 1.13-1.15 2.76s1.18 3.2 1.35 3.43c.17.22 2.33 3.56 5.66 4.99a7.7 7.7 0 002.37.38c.9 0 1.75-.37 2.38-1.04a2.92 2.92 0 00.84-2.02c0-.33-.13-.53-.3-.66z"/>
  </svg>
  <span class="text-center font-bold">Suporte</span>
</a>

<script>
  const btn = document.getElementById('btn-suporte-whatsapp');

  setInterval(() => {
    btn.classList.toggle('show-text');
  }, 5000);
</script>
